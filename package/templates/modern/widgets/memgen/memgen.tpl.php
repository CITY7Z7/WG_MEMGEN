<?php $this->addCSS($this->getTplFilePath('widgets/memgen/css/memgen.css', false)); ?>

<div class="errorsContainer">
    <div class="container-fluid mt-2">
        <div class="row">
            <div class="col-12" id="errorsContainer" style="max-width:500px;"></div>
        </div>
    </div>
</div>


<div class="container">
    <div class="row my-2 text-center">
        <div class="col">
            <h1>CITY7Z7 Генератор Мемов</h1>
            <p class="text-muted">Простой способ создать свой собственный Мем</p>
        </div>
    </div>

    <div class="bg-white border mb-3 mt-3 p-2 rounded row shadow">
        <div class="col-lg-7 mb-3 mb-lg-0 pr-2">
            <canvas id="canvas" class="canvas border shadow-sm d-none"></canvas>
            <div id="canvasPlaceholder" class="h-100">
                <div class="shadow-sm text-center p-3 d-flex justify-content-center align-items-center">
                    <span class="text-muted"><a href="#" data-trigger="file-upload">Загрузить картинку</a>...</span>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="mb-3 bg-light py-3 px-3 border shadow-sm">
                <input type="file" name="file[]" id="file" class="inputfile input"/>
                <label for="file" class="d-flex align-items-center">
                    <span id="fileName" class="text-muted">Нет файлов</span>
                    <span class="btn btn-primary btn-sm rounded-0 d-flex align-items-center">
						<i id="captureUserMediaBtn"></i>
						<span class="mr-2">Загрузить</span>
					</span>
                </label>
            </div>

            <div id="inputsContainer"></div>

            <div class="clearfix mt-3">
                <button class="btn btn-outline-secondary float-right ml-1" id="addTextboxBtn">+ Добавить еще строчку текста</button>
            </div>

            <button type="button" class="btn btn-primary btn-block py-2 mt-1 d-flex align-items-center justify-content-center" id="generateMemeBtn" disabled autocomplete="off">
                <span class="mr-1">Генерировать</span>
            </button>
        </div>
    </div>

    <?php $this->insertJS($this->getTplFilePath('widgets/memgen/js/memgen.min.js', false)); ?>
</div>
