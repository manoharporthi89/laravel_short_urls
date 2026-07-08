<x-app-layout>


<h2 class="text-2xl font-bold mb-6">

Users

</h2>



<div class="bg-white shadow rounded p-6">



<div class="flex justify-between mb-5">


<h3 class="font-bold text-lg">

User List

</h3>



@if(auth()->user()->role=="SuperAdmin")


<a
href="{{route('users.create')}}"
class="bg-black text-white px-4 py-2 rounded"
>

Create User

</a>


@endif



</div>






<table class="w-full">


<thead>


<tr class="border-b bg-gray-100">


<th class="p-3 text-left">

Name

</th>



<th class="p-3 text-left">

Email

</th>



<th class="p-3 text-left">

Role

</th>




<th class="p-3 text-left">

Company

</th>




<th class="p-3 text-left">

Action

</th>


</tr>


</thead>






<tbody>



@forelse($users as $user)



<tr class="border-b">



<td class="p-3">


{{ $user->name }}


</td>




<td class="p-3">


{{ $user->email }}


</td>




<td class="p-3">



<span class="px-3 py-1 bg-gray-200 rounded">


{{ $user->role }}


</span>



</td>






<td class="p-3">


{{ $user->company?->name ?? '-' }}


</td>






<td class="p-3 flex gap-3">



<a
href="{{route('users.edit',$user)}}"
class="text-blue-600"
>


Edit


</a>






@if(auth()->user()->role=="SuperAdmin")


<form
method="POST"
action="{{route('users.destroy',$user)}}"
>


@csrf

@method('DELETE')



<button
onclick="return confirm('Delete user?')"
class="text-red-600"
>


Delete


</button>



</form>


@endif



</td>




</tr>






@empty



<tr>


<td
colspan="5"
class="p-5 text-center text-gray-500"
>


No users found


</td>



</tr>



@endforelse




</tbody>




</table>



</div>



</x-app-layout>