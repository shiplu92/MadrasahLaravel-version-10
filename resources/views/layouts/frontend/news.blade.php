    









    <section style="background: #fff;padding: 0px;border-bottom: 0px solid #eee;font-size: 14px;">
        <div class="container clearfix">
            <div class="row">
                <div class="col-md-1 col-3">
                    <div class="contact-info float-left" style="background:#3DCC6D;padding: 30px 30px;">
                        <a href="#" style="color: #fff;">সংবাদ</a>
                    </div>
                </div>
                <div class="col-md-11 col-9">
                    <div style="padding: 4px 2px;background:#8cc63f;">
                         
                        <marquee scrollamount="5" onMouseOver="this.setAttribute('scrollamount', 0, 0);this.stop();" OnMouseOut="this.setAttribute('scrollamount', 2, 0);this.start();">
                            <span style="background:none;color:#FFFAFC; font-weight: bold;">
                                <span style="color: #ff0000;">*&nbsp;</span>


<table>
    <tbody>
        <tr>
            <td>
                @foreach($alnotices as $key=>$data)


    




        <a href="{{route('noti.donlad',$data->image)}}" target="_blank" style="color:white;">
                                                            {{$data->name}}




    </a>
</td>
@endforeach

</tr>
</tbody>
</table>




                                  <span style="color: #ff0000;">*&nbsp;</span>
                            </span>
                        </marquee>
                   
                    </div>
                </div>
            </div>
        </div>
    </section>

   