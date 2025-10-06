@extends('layouts.app')
@section('title','Customers')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1>Customers</h1>
  <a href="{{ route('customers.create') }}" class="btn btn-primary">Novo</a>
</div>
<table class="table">
  <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Ações</th></tr></thead>
  <tbody>
  @foreach($customerss as $item)
    <tr>
      <td>{{ $item->name }}</td><td>{{ $item->email }}</td><td>{{ $item->phone }}</td>
      <td>
        <a class="btn btn-sm btn-warning" href="{{ route('customers.edit',$item) }}">Editar</a>
        <form action="{{ route('customers.destroy',$item) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">Excluir</button></form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
{ ${entity.lower()}s->links() }
@endsection
