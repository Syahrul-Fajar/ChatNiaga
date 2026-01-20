
<section class="flash-sale">
    <div class="flash-modal">
        <div id="flasModal" class="modal fade">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="flasmodalLabel"></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="flash-img">
                            <img src="{{ getFile($content->media->image->driver, $content->media->image->path) }}" alt="image" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
