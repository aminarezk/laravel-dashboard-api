@extends('layouts.app')
@extends('temp.navbar')
@section('content')
<div class="container">
    <div class="row d-flex">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">{{ __('language.User') }} <span class="badge badge-primary">{{$result->count()}}</span></div>

                <div class="card-body">
                    @if (session('mesg'))
                         <h4 class="text-center alert alert-success">{{session('mesg')}}</h4>
                    @endif
                    <table class="table table-dark text-center">
                        <thead>
                            <tr>
                                <th>{{__('language.Id')}}</th>
                                <th>{{__('language.Name')}}</th>
                                <th>{{__('language.Email')}}</th>
                                <th>{{__('language.Oprations')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($result as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{$item->name}}</td>
                                <td>{{$item->email}}</td>
                                 <td>
                                    <div class="d-flex  align-items-center">
                               <a href={{route('users.show',$item->id)}} class="btn btn-success">
                               <i class="fa-solid fa-eye"></i>{{__('language.show')}}
                                  </a>
                                <a href= {{route('users.delete',$item->id)}} class="btn btn-danger"  >
                                <i class="fa-solid fa-pencil"></i>{{__('language.delete')}}
                                  </a>
                                <a href={{route('users.edit',$item->id)}} class="btn btn-primary">
                                <i class="fa-solid fa-trash"></i>{{__('language.edit')}}
                                   </a>
                                 </td>
                            </tr>
                                
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>



        <div class="col-md-6">
            <div class="card">
                  <div class="card-header d-flex justify-content-between align-items-center">
                <div class="card-header">{{ __('language.Product') }} <span class="badge badge-primary">{{$resultP->count()}}</span></div>
                 <a href="{{route('products.create')}}" class="btn btn-success">{{__('language.create new product')}}</a>
            </div>
                <div class="card-body">
                      @if (session('mesg_prod'))
                         <h4 class="text-center alert alert-success">{{session('mesg_prod')}}</h4>
                    @endif
                <table class="table table-dark text-center">
                        <thead>
                            <tr>
                                <th>{{__('language.Image')}}</th>
                                <th>{{__('language.Id')}}</th>
                                <th>{{__('language.Name')}}</th>
                                <th>{{__('language.Description')}}</th>
                                <th>{{__('language.Oprations')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resultP as $item)
                            <tr>
                                <td><img src={{ asset('img/product/'.$item->image) }} style="width:50px"></td>
                                <td>{{$item->id}}</td>
                                <td>{{$item->name}}</td>
                                <td>{{$item->description}}</td>
                                 <td>
                                    <div class="d-flex  align-items-center">
                               <a href={{route('products.show',$item->id)}} class="btn btn-success">
                               <i class="fa-solid fa-eye"></i>{{__('language.show')}}
                                  </a>
                                <a href={{route('products.delete',$item->id)}} class="btn btn-danger">
                                <i class="fa-solid fa-pencil"></i>{{__('language.delete')}}
                                  </a>
                                <a href={{route('products.edit',$item->id)}} class="btn btn-primary">
                                <i class="fa-solid fa-trash"></i>{{__('language.edit')}}
                                   </a>
                                    </div>
                                 </td>
                            </tr>
                                
                            @endforeach
                        </tbody>

                    </table>

                </div>
            </div>
        </div>


        <div class="col-md-6">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                <div class="card-header">{{ __('language.Categories') }} <span class="badge badge-primary">{{$resultC->count()}}</span></div>
                <a href="{{route('categories.create')}}" class="btn btn-success">{{__('language.create new category')}}</a>
            </div>

                <div class="card-body">
                     @if (session('mesg_categ'))
                         <h4 class="text-center alert alert-success">{{session('mesg_categ')}}</h4>
                    @endif
                                   <table class="table table-dark text-center">
                        <thead>
                            <tr>
                                <th>{{__('language.Id')}}</th>
                                <th>{{__('language.Name')}}</th>
                                <th>{{__('language.Created_at')}}</th>
                                <th>{{__('language.Oprations')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resultC as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{$item->name}}</td>
                                <td>{{$item->created_at}}</td>
                                 <td >
                                <div class="d-flex  align-items-center">
                               <a href={{route('categories.show',$item->id)}} class="btn btn-success">
                               <i class="fa-solid fa-eye"></i>{{__('language.show')}}
                                  </a>
                             
                              {{-- <a href={{route('categories.delete',$item->id)}} class="btn btn-danger">
                                <i class="fa-solid fa-pencil"></i>{{__('language.delete')}}
                                  </a> --}}
                                <form action="{{ route('categories.delete', $item->id) }}" method="POST">
                                 @csrf
                                 @method('DELETE')
                                 <button class="btn btn-danger"><i class="fa-solid fa-pencil"></i>{{__('language.delete')}}</button>
                               </form>

                                    <a href={{route('categories.edit',$item->id)}} class="btn btn-primary">
                                <i class="fa-solid fa-trash"></i>{{__('language.edit')}}
                                   </a>
                                </div>
                                 </td>
                            </tr>
                                
                            @endforeach
                        </tbody>

                    </table>

                </div>
            </div>
        </div>


        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                <div class="card-header">{{ __('language.Orders') }} <span class="badge badge-primary">{{$resultO->count()}}</span></div>
                 <a href="{{route('orders.create')}}" class="btn btn-success">{{__('language.create new order')}}</a>
                </div>

                <div class="card-body">
                     @if (session('mesg_order'))
                         <h4 class="text-center alert alert-success">{{session('mesg_order')}}</h4>
                    @endif
                   
                <table class="table table-dark text-center">
                        <thead>
                            <tr>
                                <th>{{__('language.Id')}}</th>
                                <th>{{__('language.status')}}</th>
                                <th>{{__('language.total_price')}}</th>
                                <th>{{__('language.Oprations')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resultO as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{$item->status}}</td>
                                <td>{{$item->total_price}}</td>
                                <td>
                              <div class="d-flex  align-items-center">
                               <a href={{route('orders.show',$item->id)}} class="btn btn-success">
                               <i class="fa-solid fa-eye"></i>{{__('language.show')}}
                               </a>
                                  <form action="{{route('orders.destroy',$item->id)}}" method="POST">
                                    @csrf
                                    @method('delete')
                                 <button class="btn btn-danger">
                                   <i class="fa-solid fa-pencil"></i>{{__('language.delete')}}
                                 </button>
                                 </form>

                                    <a href={{route('orders.edit',$item->id)}} class="btn btn-primary">
                                <i class="fa-solid fa-trash"></i>{{__('language.edit')}}
                                   </a>
                              </div>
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
@endsection
