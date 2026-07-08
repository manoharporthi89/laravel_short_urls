<x-app-layout>


<h2>Edit User</h2>


<form 
method="POST"
action="{{ route('users.update',$user) }}"
>

@csrf

@method('PUT')


<label>Name</label>

<br>


<input
type="text"
name="name"
value="{{ $user->name }}"
>


<br><br>


<label>Company</label>

<br>


<select name="company_id">


@foreach($companies as $company)


<option 
value="{{ $company->id }}"

@if($company->id == $user->company_id)
selected
@endif
>


{{ $company->name }}


</option>


@endforeach


</select>


<br><br>


<label>Role</label>

<br>


<select name="role">


@php

$roles = [
    'Admin',
    'Member'];

@endphp



@foreach($roles as $role)


<option 
value="{{ $role }}"

@if($user->role == $role)
selected
@endif
>


{{ $role }}


</option>


@endforeach


</select>


<br><br>


<button type="submit">

Update

</button>


</form>


</x-app-layout>