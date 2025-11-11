@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
    <!-- Small boxes (Stat box) -->
     <div class="row">
       <div class="col-lg-3 col-6">
         <!-- small box -->
         <div class="small-box bg-info">
           <div class="inner">
             <h3>{{ number_format($eligibleStudents) }}</h3>
             <p>Eligible students</p>
           </div>
           <div class="icon">
             <i class="fa fa-users"></i>
           </div>
           <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
         </div>
       </div>
       <!-- ./col -->
       <div class="col-lg-3 col-6">
         <!-- small box -->
         <div class="small-box bg-success">
           <div class="inner">
             <h3>{{ number_format($servedMeals) }}</h3>
             <p>Served Meals</p>
           </div>
           <div class="icon">
             {{-- <i class="ion ion-stats-bars"></i> --}}
             <i class="fa fa-utensils"></i>
           </div>
           <a href="{{ route('admin.manage-orders.index',['status'=>'Served']) }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
         </div>
       </div>
       <!-- ./col -->
       <div class="col-lg-3 col-6">
         <!-- small box -->
         <div class="small-box bg-warning">
           <div class="inner">
             <h3>{{ number_format($pendingOrders) }}</h3>
             <p>Pending orders</p>
           </div>
           <div class="icon">
             <i class="fa fa-mug-hot"></i>
           </div>
           <a href="{{ route('admin.manage-orders.index',['status'=>'Pending']) }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
         </div>
       </div>
       <!-- ./col -->
       <div class="col-lg-3 col-6">
         <!-- small box -->
         <div class="small-box bg-danger">
           <div class="inner">
             <h3>{{ number_format($cancelledOrders) }}</h3>
             <p>Cancelled Orders</p>
           </div>
           <div class="icon">
             <i class="ion ion-pie-graph"></i>
           </div>
           <a href="{{ route('admin.manage-orders.index',['status'=>'Cancelled']) }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
         </div>
       </div>
       <!-- ./col -->
     </div>
     <!-- /.row -->
     <!-- Main row -->
     <div class="row">
       <!-- Left col -->
       <section class="col-lg-12 connectedSortable">
         <!-- Custom tabs (Charts with tabs)-->
         <div class="card">
           <div class="card-header">
             <h3 class="card-title">
               <i class="fas fa-utensils mr-1"></i>
               Latest Orders
             </h3>
           </div><!-- /.card-header -->
           <div class="card-body table-responsive p-0">
             <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Type</th>
                        <th>Meal</th>
                        <th>Order Time</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestOrders as $order)
                        <tr>
                            <td class="p-2">{{ $order->user->name }}</td>
                            <td class="p-2">{{ $order->meal_type }}</td>
                            <td class="p-2">{{ $order->menu->name }}</td>
                            <td class="p-2">{{ \Carbon\Carbon::parse($order->created_at)->diffForHumans() }}</td>
                            <td class="p-2 text-right">
                                <a href="{{ route('admin.manage-orders.show', $order->id) }}" class="btn btn-primary btn-sm">View Order</a>
                            </td>
                        </tr>
                    @empty
                        
                    @endforelse
                </tbody>
             </table>
           </div><!-- /.card-body -->
         </div>
         <!-- /.card -->
       </section>
       <!-- /.Left col -->
     </div>
     <!-- /.row (main row) -->
@endsection