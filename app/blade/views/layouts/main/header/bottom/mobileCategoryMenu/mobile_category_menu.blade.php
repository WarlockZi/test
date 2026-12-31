@foreach (app('rootCategoriesOrderedByName')->toArray() as $child)


    @include('layouts.main.header.bottom.mobileCategoryMenu.li', compact('child'))

@endforeach