














<div class="modal fade" id="ADDModal" tabindex="-1" aria-labelledby="ADDModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="submit" class="btn btn-block btn-danger disabled" style="border-left: 30px; color:white;text-align: left;font-size: 19px;font-family:12px;">Room</button>
        
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
 
       
   <form action="{{route('TclassRoomController.store')}}" method="Post" enctype="multipart/form-data">
        @csrf
      <div class="modal-body">
          <div class="form-group">
            <label for="category_name">Room Number</label>
            <input type="text" class="form-control"  name="room_name" required="" placeholder="Room Number">
       <font style="color:red;">{{($errors->has('room_name'))?($errors->first('room_name')):''}}</font>
   
  <font style="color:red;">{{($errors->has('username'))?($errors->first('username')):''}}</font>








          </div>

    <div class="form-group">
            <label for="category_name">Building Name</label>
            <input type="text" class="form-control"  name="Building" required="" placeholder="Building Name">
      
   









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



