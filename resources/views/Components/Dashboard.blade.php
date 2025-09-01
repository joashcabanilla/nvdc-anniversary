@extends('Layouts.Admin')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row">
                <h1 class="m-0 font-weight-bold p-2 tabTitle">DASHBOARD</h1>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="small-box bg-gradient-orange card card-primary elevation-3">
                        <div class="inner">
                            <h3 class="font-weight-bold text-white totalMembers">{{$data["totalMembers"]}}</h3>
                            <h5 class="font-weight-bold text-white">TOTAL MEMBERS</h5>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <a href="{{route("admin.members")}}" class="small-box-footer font-weight-bold">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="small-box bg-gradient-teal card card-primary elevation-3">
                        <div class="inner">
                            <h3 class="font-weight-bold text-white totalRegistered">{{$data["totalRegistered"]}}</h3>
                            <h5 class="font-weight-bold text-white">TOTAL REGISTERED</h5>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <a href="{{route("admin.members")}}" class="small-box-footer font-weight-bold">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                @php
                    $bgColor = ["bg-gradient-primary","bg-gradient-danger","bg-gradient-success"];
                    $index = 0;
                @endphp
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card card-primary card-outline elevation-3 p-2">
                        <div class="table-responsive">
                            <table id="dashboardTable" class="table table-hover table-bordered table-striped m-0">
                                <thead>
                                    <tr class="bg-primary">
                                        <th rowspan="2" class="p-2 text-center align-middle">
                                            <h5 class="font-weight-bolder m-0 p-0">BRANCH</h5>
                                        </th>
                                        <th rowspan="2" class="p-2 text-center align-middle">
                                            <h5 class="font-weight-bolder m-0 p-0">TOTAL</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data["totalPerBranch"] as $branch => $total)
                                        <tr class="table-success">
                                            <td class="p-2 text-center align-middle">
                                                <h5 class="font-weight-bolder m-0 p-0">{{$branch}}</h5>
                                            </td>
                                            <td class="p-2 text-center align-middle">
                                                <h5 class="font-weight-bolder m-0 p-0">{{number_format($total,0,".",",")}}</h5>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </section>
</div>
@endsection