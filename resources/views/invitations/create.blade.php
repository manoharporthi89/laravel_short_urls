<x-app-layout>


<h2 class="text-2xl font-bold mb-6">

Create Invitation

</h2>




<div class="bg-white shadow rounded p-6 max-w-xl">




<form
method="POST"
action="{{route('invitations.store')}}"
>


@csrf





<label class="font-bold">

Select User

</label>



<select
name="user_id"
class="border p-2 rounded w-full mt-2"
required
>


<option value="">

Choose User

</option>



@foreach($users as $user)



<option value="{{$user->id}}">


{{$user->name}}

-

{{$user->role}}


</option>



@endforeach



</select>





<br><br>






<label class="font-bold">

Company

</label>




<select
name="company_id"
class="border p-2 rounded w-full mt-2"
required
>




@foreach($companies as $company)



<option value="{{$company->id}}">


{{$company->name}}


</option>



@endforeach




</select>





<br><br>





<button
class="bg-black text-white px-5 py-2 rounded"
>


Send Invitation


</button>





</form>



</div>



</x-app-layout>