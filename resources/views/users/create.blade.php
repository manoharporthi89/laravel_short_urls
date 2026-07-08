<x-app-layout>


<h2>Create User</h2>


<form method="POST"
action="{{route('users.store')}}">


@csrf



<input 
name="name"
placeholder="Name"
>


<br>



<input 
name="email"
placeholder="Email"
>


<br>



<input
type="password"
name="password"
placeholder="Password"
>


<br>



<select name="company_id">


@foreach($companies as $company)

<option value="{{$company->id}}">

{{$company->name}}

</option>

@endforeach


</select>



<br>



<select name="role">


<option>
Admin
</option>

<option>
Member
</option>


</select>



<br>


<button>

Create

</button>


</form>


</x-app-layout>