<li class="nav-item nav-expand">

    <div class="nav-link nav-expand-link">
        {!!$child['name']!!}

        {!!\app\view\components\Icon\Icon::arrowRight()!!}

    </div>

    <ul class="nav-items nav-expand-content">

        <li class="nav-item">
            @if(count($child['children']))
                @foreach($child['children'] as $child)
                    @include('layouts.main.header.bottom.mobileCategoryMenu.li', compact('child'))
                @endforeach
            @endif

        </li>

    </ul>
</li>