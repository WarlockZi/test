@php
    use app\repository\MobileMenuRepository;
    use app\view\components\Icon\Icon;
@endphp

<nav class="nav-drill">
    <ul class="nav-items">


        <li class="nav-item nav-expand" >
            <div class="nav-link nav-expand-link">
                Каталог
                {!!Icon::arrowRight()!!}
            </div>
            <ul class="nav-items nav-expand-content">
                @include('layouts.main.header.bottom.mobileCategoryMenu.mobile_category_menu')
            </ul>
        </li>

        @foreach(MobileMenuRepository::items() as $item)
            <li class="nav-item">
                <a class="nav-link" href="/main/{!!$item['path']!!}">
                    {!!$item['title']!!}
                </a>
            </li>
        @endforeach


    </ul>
    <div class="mob-menu-contacts">
        <a href="tel:+79815068191" onclick="YM('click_on_phone')">8 (909) 594-29-11</a>
        <a href="mailto:10@vitexopt.ru" onclick="YM('click_on_email')">10@vitexopt.ru</a>
        <button id="burger-call-me" class="call-me" title="Заказать обратный звонок">Позвоните мне !</button>
    </div>
</nav>