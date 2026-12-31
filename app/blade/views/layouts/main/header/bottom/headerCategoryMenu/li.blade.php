<li class="h-cat_item">
    @if(count($child['children']))
        <div class="wrap">

            <a href="{{$href}}">{{$child['name']}}</a>
            <span class="arrow">{!!\app\view\components\Icon\Icon::arrowRight()!!}</span>
        </div>
        @include('layouts.main.header.bottom.headerCategoryMenu.ul', compact('child'))
    @else
        <a href={{$href}}>{{$child['name']}}</a>
    @endif

</li>