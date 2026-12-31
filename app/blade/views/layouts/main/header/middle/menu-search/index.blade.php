@php
    use app\view\components\Icon\Icon;
@endphp

<div class="search">

    <button id="ham" class="catalog-button" title="Каталог">
        {!!Icon::gamb()!!}
        <span>Меню</span>
    </button>

    @include('layouts.main.header.bottom.mobile_menu')
    @include('layouts.share.header.search_panel')


</div>
