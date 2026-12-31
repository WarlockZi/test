@php
    use app\view\components\Icon\Icon;
@endphp
<ul class="utils">

    <li>
        <a href="/cart" class="util-item cart-link" title="Корзина">

            @if (app('orderItemsCount'))
                <div class="count show">{!!APP->get('orderItemsCount')!!}</div>
            @endif

            {!!Icon::shoppingCart('feather')!!}
        </a>
    </li>


    <li>
        <a href="/compare" class="util-item compare" title="Сравнить товары">
            {!!Icon::chart()!!}
        </a>
    </li>
    <li>
        <a href="/like" class="util-item like" title="Избранное">
            {!!Icon::heart3()!!}
        </a>
    </li>

</ul>

