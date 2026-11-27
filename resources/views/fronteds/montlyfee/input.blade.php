  










  <div class="row">
                            <div class="col-12">
                                <div class="basic-form">
                                    <h5 class="dz-title">Online Monthly Fees </h5>
                                   
<form action="{{route('Freeemonthly.index')}}" method="Get" enctype="multipart/form-data" target="_blank">
    @csrf

                                        <div class="tab" style="display: block;">
                                            <div class="mb-3 form-input yearDropDownShowHide">
                                                <label for="pin">Year/Session <span style="color:red;">*</span></label>
                                                <select class="form-control" name="year" 
                                                required>
                                                 <option>Select</option>


                                                    @foreach($yeear as $key=>$row)

                                                    <option value="{{$row->id}}">{{$row->session}}</option>

                                                     @endforeach



                                            



                                                                    </select>

                                            </div>
















































                                        

                                            <div class="mb-3 form-input">
                                                <label for="pin">Student ID <span style="color:red;">*</span></label>
                                                <input type="text" placeholder="Write the Student ID" required name="student_id" autocomplete="off" class="form-control" >
                                            </div>



                                            <div class="mb-3 form-input" style="display:none;">
                                                <label for="pin">Verify Type <span style="color:red;">*</span></label>
                                                <select name="verify_type" id="verify_type" class="form-control">
                                    <option value="M">Mobile</option>
                                </select>
                                            </div>

                                            <div class="mb-3 form-input" id="div_mobile" style="display:none;">
                                                <label for="pin">Mobile <span style="color:red;">*</span></label>
                                                <input type="hidden" class="form-control" name="mobile" value="0" id="mobile">
                                            </div>

                                            <div class="mb-3 form-input" id="div_password" style="display:none;">
                                                <label for="pin">Password <span style="color:red;">*</span></label>
                                                <input type="password" class="form-control" maxlength="20" minlength="3" name="txt_password" id="txt_password">

                                            </div>






                                            <div style="overflow:auto;">
                                                <div style="float:right;">
                                                    <button type="submit"  class="btn mt-2 btn-primary btn-rounded"> submit</button>
                                                </div>
                                            </div>


                                        </div>

                                    </form>

                                    <div class="row">
                                        <div class="col-md-12" id="payment_sheet_div">

                                        </div>
                                    </div>



                                </div>
                            </div>
                        </div>
