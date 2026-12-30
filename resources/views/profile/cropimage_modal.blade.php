<div class="modal fade bd-example-modal-lg imagecrop" id="model" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Crop Profile</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                    <img id="image" src="https://avatars0.githubusercontent.com/u/3456749">
                </div>
                <div class="col-md-12 mt-3">
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary zoom" data-method="zoom" data-option="0.1" data-toggle="tooltip" data-animation="false" title="Zoom In" >
                            <span class="fa fa-search-plus"></span>
                        </button>
                        <button type="button" class="btn btn-primary zoom" data-method="zoom" data-option="-0.1" data-toggle="tooltip" data-animation="false" title="Zoom Out">
                            <span class="fa fa-search-minus"></span>
                        </button>
                    </div>
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary move" data-toggle="tooltip" data-animation="false" data-method="move" data-option="10" data-second_option="0" title="Move Left">
                            <span class="fa fa-arrow-left"></span>
                        </button>
                        <button type="button" class="btn btn-primary move" data-toggle="tooltip" data-animation="false" data-method="move" data-option="-10" data-second_option="0" title="Move Right">

                      <span class="fa fa-arrow-right"></span>
                        </button>
                        <button type="button" class="btn btn-primary move" data-toggle="tooltip" data-animation="false" data-method="move" data-option="0" data-second_option="10" title="Move Up">
                            <span class="fa fa-arrow-up"></span>
                        </button>
                        <button type="button" class="btn btn-primary move" data-toggle="tooltip" data-animation="false" data-method="move" data-option="0" data-second_option="-10" title="Move Down">
                            <span class="fa fa-arrow-down"></span>
                        </button>
                    </div>
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary rotate" data-toggle="tooltip" data-animation="false" data-method="rotate" data-option="-45" title="Rotate Left">
                            <span class="fas fa-undo"></span>
                        </button>
                        <button type="button" class="btn btn-primary rotate" data-toggle="tooltip" data-animation="false" data-method="rotate" data-option="45" title="Rotate Right">
                            <span class="fa fa-redo"></span>
                        </button>
                    </div>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-success crop" id="crop">Crop and Save</button>
          </div>
      </div>
    </div>
</div>