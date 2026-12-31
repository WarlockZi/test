<?php

namespace app\controller\Admin;


use app\formRequest\ContentableRequest;
use app\formRequest\ProductUpdateRequest;
use app\formRequest\StoreProductMainImageRequest;
use app\formView\ProductFormView;
use app\model\Product;
use app\model\ProductUnit;
use app\repository\ProductRepository;
use app\repository\UpdateOrCreateRepository;
use app\service\AuthService\AuthService;
use app\service\Breadcrumbs\BreadcrumbsService;
use app\service\Product\ProductService;
use app\service\Router\IRequest;
use JetBrains\PhpStorm\NoReturn;


class ProductController extends AdminscController
{
    protected string $model;

    public function __construct(
        private readonly ProductService $service,
        private ProductRepository       $repo,
    )
    {
        $this->model = 'model';
        parent::__construct();
    }

    #[NoReturn]
    public function actionSaveMainImage(StoreProductMainImageRequest $request): void
    {
        $mainImage = $this->service->saveMainImage($request->validated());
        response()->json(compact('mainImage'));
    }
    #[NoReturn]
    public function actionContenteditable(ContentableRequest $request): void
    {
        $validated = $request->validated();
        $message   = UpdateOrCreateRepository::process($validated, $this->model);
        response()->popup($message);
    }



    public function actionDelete(IRequest $request): void
    {
        if ($request->body()['relation']['name'] === 'units') {

            $product_id    = $request->body()['id'];
            $product_1s_id = Product::select('1s_id')->find($product_id)['1s_id'];
            $unit_id       = $request->body()['relation']['id'];
            $productUnit   = ProductUnit::where([
                'product_1s_id' => $product_1s_id,
                'unit_id' => $unit_id
            ])->first();

            $isFromS = $productUnit->is_from_1s;
            if ($isFromS) {
                $user = AuthService::getUser();
                $olia = $user->isOlya();
                if (!$olia) response()->json(['popup' => 'Удалять единицы из 1с может только Оля Ордина']);
            } else {
                $productUnit->delete();
                response()->json(['id' => $unit_id, 'popup' => 'Единица удалена']);
            }
        }
    }

    public function actionChangeunit(ProductUpdateRequest $request): void
    {
        $request = $request->validated();
        $this->service->changeUnit($request);
    }

    public function actionChangeisshippable(ProductUpdateRequest $req): void
    {
        $req = $req->validated();
        $this->service->Changeisshippable($req);
    }

    public function actionChangeMultiplier(ProductUpdateRequest $request): void
    {
        $request = $request->validated();
        $this->service->changeMultiplier($request);
    }

    public function actionChangeval(IRequest $request)
    {
        $this->service->changeVal($request);
    }
    public function actionDeleteunit(IRequest $request): void
    {
        $this->service->deleteUnit($request);
    }
    #[NoReturn]
    public function actionEdit(IRequest $request): void
    {
        $prod = $this->repo->edit($request->id);
        if (!$prod) {
            view('admin.product.notFound');
        }
        $breadcrumbs = BreadcrumbsService::generate($prod->category, true);
        $start       = microtime(true);
        $catItem     = ProductFormView::edit($prod);
        $total       = microtime(true) - $start;
        view('admin.product.edit', compact('catItem', 'breadcrumbs'));
    }
    public function actionChangepromotion(IRequest $request): void
    {
        $this->service->changePromotion($request);
    }
}

