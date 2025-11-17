@extends('admin.layout.app')
@section('content')
    <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="mb-1">Locations list</h4>

              <p class="mb-6">
                Locations is called Dashboard also
              </p>
              <!-- Role cards -->
              <div class="row g-6" style="display:flex;flex-direction:row">
                 @if($locations)
                @foreach($locations as $location)
                 
                <a
 
  href="{{ url('locations',$location->id) }}"
  class="menu-link btn btn-danger"
  style="width:150px;margin:10px"
  
>{{$location->name}}</a>
    @endforeach
                @endif
</div>
                
            
                    
              
                <div class="col-12">
                  <h4 class="mt-6 mb-1">Items</h4>
                  <p class="mb-0">
                    Below Items displays against the Locations
                  </p>
                </div>
                <div class="col-12">
                  <!-- Role Table -->
                  <div class="card">
                    <div class="card-datatable">
                        
                      <table class="datatables-users table border-top">
                        <thead>
                          <tr>
                            <th>S. No.</th>
                            <th>ID</th>
                            <th>Item Name</th>
                            <th>Dahboard</th>
                            <th>GL Code</th>
                            <th>Location Code</th>
                            <th>Department Code</th>
                            <th>kpis</th>
                          </tr>
                        </thead>
                        @if($items)
                        @foreach($items as $item)
                        <tr>
                          <td>{{$item->id}}</td>
                          <td>{{$item->code}}</td>
                          <td>{{$item->name}} <br/> ( {{$item->sub_name ? $item->sub_name : 'No sub name'}} )</td>
                          <td>{{$item->dashboard}}</td>
                          <td>{{$item->gl_code}}</td>
                          <td>{{$item->location_code}}</td>
                          <td>{{$item->department_code}}</td>
                          <td>{{$item->kpis}}</td>
                        </tr>
                        
                        @endforeach
                      @endif
                      </table>
                    </div>
                  </div>
                  <!--/ Role Table -->
                </div>
              </div>
              <!--/ Role cards -->
  
            </div>
       

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
     

@endsection