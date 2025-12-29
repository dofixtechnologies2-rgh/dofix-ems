@extends('hrms.layouts.base')

@section('content')

        <!-- -------------- Topbar -------------- -->
<header id="topbar" class="alt">
    <div class="topbar-left">
        <ol class="breadcrumb">
            <li class="breadcrumb-icon">
                <a href="/dashboard">
                    <span class="fa fa-home"></span>
                </a>
            </li>
            <li class="breadcrumb-active">
                <a href="/dashboard">Dashboard</a>
            </li>
            <li class="breadcrumb-link">
                <a href="/dashboard">Home</a>
            </li>
            <li class="breadcrumb-current-item">Dashboard</li>
        </ol>
    </div>

</header>
<!-- -------------- /Topbar -------------- -->

<!-- -------------- Content -------------- -->
<section id="content" class="table-layout animated fadeIn">

    <!-- -------------- Column Center -------------- -->
    <div class="chute chute-center">
        <div class="row g-4 text-center mb-4">
            <div class="row g-4">
        
                  <!-- Employees -->
                  <div class="col-md-4">
                      <div class="card stat-card bg-primary text-white">
                          <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                              <div class="stat-icon mb-3">
                                  <i class="bi bi-people-fill"></i>
                              </div>
                              <h6 class="text-uppercase opacity-75 mb-1">Total Employees</h6>
                              <h2 class="fw-bold mb-0">{{ $employeesCount }}</h2>
                          </div>
                      </div>
                  </div>
              
                  <!-- Departments -->
                  <div class="col-md-4">
                      <div class="card stat-card bg-success text-white">
                          <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                              <div class="stat-icon mb-3">
                                  <i class="bi bi-diagram-3-fill"></i>
                              </div>
                              <h6 class="text-uppercase opacity-75 mb-1">Total Departments</h6>
                              <h2 class="fw-bold mb-0">{{ $clientsCount }}</h2>
                          </div>
                      </div>
                  </div>
              
                  <!-- Teams -->
                  <div class="col-md-4">
                      <div class="card stat-card bg-warning text-white">
                          <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                              <div class="stat-icon mb-3">
                                  <i class="bi bi-people"></i>
                              </div>
                              <h6 class="text-uppercase opacity-75 mb-1">Total Teams</h6>
                              <h2 class="fw-bold mb-0">{{ $teamsCount }}</h2>
                          </div>
                      </div>
                  </div>
                </div>
            </div>

        <!------------------Bar Graph------------------------------->
        
        <div class="row" style="margin-top:15px;">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded shadow-sm">
                         <div class="d-flex align-items-center">
                             <h4 class="fw-bold text-black">
                                 <i class="bi bi-graph-up"></i> Employee Join Progress
                             </h4>
                         </div>
                     
                         <div class="d-flex align-items-center p-4">
                             <label for="filterSelect" class="me-2 fw-semibold text-secondary mb-0">View:</label>
                             <select id="filterSelect" class="form-select form-select-md">
                                 <option value="day">Daily</option>
                                 <option value="month" selected>Monthly</option>
                                 <option value="year">Yearly</option>
                             </select>
                         </div>
                    </div>

        
                    <div style="height: 400px; position: relative;">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
        </div>


        <!-----------Recently joined Employess------------>
        <div class="row" style="margin-top:15px;">
           <!-- <h3 class="mb-4">Recently Joined Employees</h3> -->

           <div class="card shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0 fw-semibold">Recently Joined Employees</h3>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Sno.</th>
                <th>Name</th>
                <th>Department</th>
                <th>Phone</th>
                <th>Current Address</th>
                <th>Joining Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $index => $employee)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->department }}</td>
                    <td>{{ $employee->number }}</td>
                    <td>{{ $employee->current_address }}</td>
                    <td>{{ \Carbon\Carbon::parse($employee->joining_date)->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $employee->status == 1 ? 'bg-success' : 'bg-danger' }}">
                            {{ $employee->status == 1 ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No employees found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

        </div>
    </div>
</div>

        </div>


        <!-- -------------- Quick Links -------------- -->
        <!-- <div class="row">
            @if(Auth::user()->isHR())
            <div class="col-sm-6 col-xl-3">
                <div class="panel panel-tile">
                    <div class="panel-body">
                        <div class="row pv10">
                            <div class="col-xs-5 ph10">
                                <img src="{{ URL::asset('assets/img/pages/clipart2.png') }}" class="img-responsive mauto" alt=""/></div>
                            <div class="col-xs-7 pl5">
                                <h3 class="text-muted"><a href="{{route('employee-manager')}}"> EMPLOYEE MANAGER</a></h3>
                                {{--<h2 class="fs50 mt5 mbn">385</h2>--}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="panel panel-tile">
                    <div class="panel-body">
                        <div class="row pv10">
                            <div class="col-xs-5 ph10"><img src="{{ URL::asset('assets/img/pages/clipart0.png') }}"
                                                            class="img-responsive mauto" alt=""/></div>
                            <div class="col-xs-7 pl5">
                                <h3 class="text-muted"> <a href="{{route('total-leave-list')}}"> LEAVE <br/> MANAGER </a></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="panel panel-tile">
                        <div class="panel-body">
                            <div class="row pv10">
                                <div class="col-xs-5 ph10"><img src="{{ URL::asset('assets/img/pages/Laptop Sketch-64x64') }}"
                                                                class="img-responsive mauto" style="height: 100px; width: 100px;" alt=""/></div>
                                <div class="col-xs-7 pl5">
                                    <h3 class="text-muted"> <a href="{{route('asset-listing')}}"> ASSET <br /> MANAGER </a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="panel panel-tile">
                        <div class="panel-body">
                            <div class="row pv10">
                                <div class="col-xs-5 ph10"><img src="{{ URL::asset('assets/img/pages/dollar.jpg') }}"
                                                                class="img-responsive mauto" style="height: 100px; width: 100px;" alt=""/></div>
                                <div class="col-xs-7 pl5">
                                    <h3 class="text-muted"> <a href="{{route('expense-list')}}"> EXPENSE <br /> MANAGER </a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <div class="col-sm-6 col-xl-3">
                <div class="panel panel-tile">
                    <div class="panel-body">
                        <div class="row pv10">
                            <div class="col-xs-5 ph10"><img src="{{ URL::asset('assets/img/pages/clipart5.png') }}"
                                                            class="img-responsive mauto" alt=""/></div>
                            <div class="col-xs-7 pl5">
                                <h3 class="text-muted"><a href="{{route('attendance-manager')}}"> ATTENDANCE MANAGER </a></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            
                @if(!Auth::user()->isHR())
                <div class="col-sm-6 col-xl-3">
                    <div class="panel panel-tile">
                        <div class="panel-body">
                            <div class="row pv10">
                                <div class="col-xs-5 ph10"><img src="{{ URL::asset('assets/img/pages/clipart0.png') }}"
                                                                class="img-responsive mauto" alt=""/></div>
                                <div class="col-xs-7 pl5">
                                    <h3 class="text-muted"><a href="{{route('my-leave-list')}}"> LEAVES </a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

            <div class="col-sm-6 col-xl-3">
                <div class="panel panel-tile">
                    <div class="panel-body">
                        <div class="row pv10">
                            <div class="col-xs-5 ph10"><img src="{{ URL::asset('assets/img/pages/clipart6.png') }}"
                                                            class="img-responsive mauto" alt=""/></div>
                            <div class="col-xs-7 pl5">
                                <h3 class="text-muted"><a href="{{route('hr-policy')}}"> HR POLICIES </a></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                @if($events)
                <div class="col-md-12">
                    <h3 class="mb10 mr5 notification" data-note-style="primary" style="color: darkturquoise">Latest &nbsp; Events </h3>
                @foreach (array_chunk($events, 3, true) as $results)
                    <table class="table">
                        <tr>
                            @foreach($results as $event)
                            <td>
                                <div class='fc-event fc-event-primary' data-event="primary">
                                <div class="fc-event-icon" style="color: darkslateblue">
                                    <span class="fa fa-exclamation"></span>
                                </div>
                                <div class="fc-event-desc blink" id="blink">
                                    <a href="{{route('create-event')}}" ><b>{{ \Carbon\Carbon::createFromTimestamp(strtotime($event->date))->diffForHumans()}} </b> {{$event->name}}</a>
                                </div>
                                    </div>
                            </td>
                            @endforeach
                        </tr>
                    </table>
                    @endforeach
               </div>
                @endif

                @if($meetings)
                <div class="col-md-12">
                    <h3 class=" mb10 mr5 notification" data-note-style="primary" style="color: darkturquoise"> Latest &nbsp;&nbsp; Meetings </h3>
                    @foreach (array_chunk($meetings, 3, true) as $results)
                        <table class="table">
                            <tr>
                                @foreach($results as $meeting)
                                    <td>
                                        <div class='fc-event fc-event-primary' data-event="primary">
                                            <div class="fc-event-icon" style="color: darkslateblue">
                                                <span class="fa fa-exclamation"></span>
                                            </div>
                                            <div class="fc-event-desc blink" id="blink">
                                                <b>{{ \Carbon\Carbon::createFromTimestamp(strtotime($meeting->date))->diffForHumans()}} </b> {{$meeting->name}}
                                            </div>
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    @endforeach
                </div>
                    @endif


             </div> -->
           </div>
         </section>

         
    @endsection