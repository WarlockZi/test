@php
    use app\view\components\Icon\Icon;
@endphp

<div class="middle" itemscope itemtype="https://schema.org/Organization">

    <div class="column none">
        <h3>Компания</h3>
        <p itemprop="name">Витекс</p>
    </div>

    @include('layouts.main.header.middle.logo')
    @include('layouts.main.header.middle.menu-search.index')
    @include('layouts.main.header.middle.utils.index')

    @include('layouts.main.header.middle.call_me')
    @include('layouts.main.header.middle.user_menu')


</div>