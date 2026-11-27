














<div class="modal fade" id="ADDModal" tabindex="-1" aria-labelledby="ADDModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="submit" class="btn btn-block btn-danger disabled" style="border-left: 30px; color:white;text-align: left;font-size: 19px;font-family:12px;">Class</button>
        
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
 
       
   <form action="{{route('class.store')}}" method="Post" enctype="multipart/form-data">
        @csrf
      <div class="modal-body">
          <div class="form-group">
            <label for="category_name">Class</label>
            <input type="text" class="form-control"  name="name" required="" placeholder="Class">
       <font style="color:red;">{{($errors->has('name'))?($errors->first('name')):''}}</font>
   









            <small id="emailHelp" class="form-text text-muted">This is your main 
            Class</small>
          </div>



      <div class="form-group">
            <label for="category_name">Status</label>
          <input type="checkbox" name="status" value="1"  data-bootstrap-switch data-off-color="danger" data-on-color="success">
   
   









            <small id="emailHelp" class="form-text text-muted">Active and disActive
            </small>
          </div>
























   </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save </button>
      </div>
    </div>
  </div>
</div>



