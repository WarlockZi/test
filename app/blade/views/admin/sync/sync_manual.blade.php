@extends('layouts.admin.admin')

@section('content')
{{--    @deb--}}
    @php
        use app\view\components\Icon\Icon;

        $import_exists = !isset($loadFiles['import']);
        $offer_exists = !isset($loadFiles['offer']);

        $showDnd = (!$import_exists || !$offer_exists)?'slide-out':'';

        $showImport = !$import_exists?'slide-in':'';
        $showOffer = !$offer_exists?'slide-in':'';
        $showNoFiles = (!$import_exists && !$offer_exists)?'slide-out':'';

        $buttonDisabled = !$import_exists||$offer_exists?'disabled':'';

    @endphp

{{--    @deb--}}
    <div class="sync-manual" data-jsmodule="syncmanual">


        <div class="files-list">
            <div class="buttons-group">

                <button id="start-sync" class="button button-rounded {!!$buttonDisabled!!}">
                    <span class="btn__text">Загрузить обновление</span>
                    <span class="btn__spinner"></span>
                </button>

                <button id="delete-files" class="button button-rounded ">Удалить файлы</button>
            </div>
            <div class="files-dnds {!!$showDnd!!}">
                <fieldset id="importDnd">
                    <legend>Перетащить файлы (можно сразу оба)</legend>
                    <div dndfile class='add-file'>{!!Icon::plus()!!}</div>
                </fieldset>
            </div>

            <div id='no-files' class="no-files {{$showNoFiles}}">нет файлов</div>

            <p id='offer' class="file {{$showOffer}}">offers0_1.xml</p>

            <p id='import' class="file {{$showImport}}">import0_1.xml</p>


        </div>


        <div class="buttons">

            <div class="buttons-group">
                <button id="load-categories" class="button button-rounded">
                    <span class="btn__text">Загрузить категории</span>
                    <span class="btn__spinner"></span>
                </button>

                <button id="load-products" class="button button-rounded">
                    <span class="btn__text">Загрузить товары</span>
                    <span class="btn__spinner"></span>
                </button>
                <button id="load-prices" class="button button-rounded">
                    <span class="btn__text">Загрузить цены и остатки</span>
                    <span class="btn__spinner"></span>
                </button>
            </div>
        </div>

        <div class="loggs">

            <div class="buttons-group">
                <button id="clean-sync-success-log" class="button button-rounded">
                    <span class="btn__text">Очистить логи</span>
                    <span class="btn__spinner"></span>
                </button>
            </div>

            <div class="log-strings">
                @if(isset($logLines))
                    @foreach($logLines as $text)
                        <div class="log-string">{!!$text!!}</div>
                    @endforeach
                @endif
            </div>

        </div>

@endsection
