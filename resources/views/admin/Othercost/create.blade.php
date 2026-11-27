














<div class="modal fade" id="ADDModal" tabindex="-1" aria-labelledby="ADDModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="submit" class="btn btn-block btn-danger disabled" style="border-left: 30px; color:white;text-align: left;font-size: 19px;font-family:12px;">Other's Cost</button>
        
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
 
       
   <form action="{{route('otherCostController.store')}}" method="Post" enctype="multipart/form-data">
        @csrf
      <div class="modal-body">
          <div class="form-group">
            <label for="category_name">Name</label>
            <input type="text" class="form-control"  name="name" required="" placeholder="Name">
       <font style="color:red;">{{($errors->has('name'))?($errors->first('name')):''}}</font>
   









            <small id="emailHelp" class="form-text text-muted">This is your main 
            Name</small>
          </div>
        <div class="form-group">
            <label for="category_name">Amount</label>
            <input type="text" class="form-control"  name="Amount" required="" placeholder="Amount">
       <font style="color:red;">{{($errors->has('Amount'))?($errors->first('Amount')):''}}</font>
   









            <small id="emailHelp" class="form-text text-muted">This is your main 
            Amount</small>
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



