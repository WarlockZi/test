@php
    use app\controller\Address;
    use app\view\components\Icon\Icon;
@endphp
<div
        class='location'
        itemprop="address"
        itemscope
        itemtype="https://schema.org/PostalAddress"
>

    <?= Icon::mapPin('feather'); ?>
    <span class='city' itemprop='addressLocality'>Вологда  </span>&nbsp;
    <span class='address' itemprop='streetAddress'> Рыбная 15</span>

{{--    {!!Address::getFactAddress()!!}--}}

</div>
