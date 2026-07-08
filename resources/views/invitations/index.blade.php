<x-app-layout>


<h2 class="text-2xl font-bold mb-6">

Invitations

</h2>


<div class="bg-white shadow rounded p-6">


<a
href="{{route('invitations.create')}}"
class="bg-black text-white px-4 py-2 rounded"
>

Create Invitation

</a>


<br><br>


<table class="w-full">


<tr class="bg-gray-100">


<th class="p-3">

User

</th>


<th class="p-3">

Company

</th>


<th class="p-3">

Invited By

</th>


<th class="p-3">

Status

</th>


</tr>





@foreach($invitations as $invitation)


<tr class="border-b">


<td class="p-3">


{{$invitation->user->name}}

(
{{$invitation->user->role}}
)


</td>




<td class="p-3">


{{$invitation->company->name}}


</td>





<td class="p-3">


{{$invitation->invitedBy->name}}


</td>




<td class="p-3">


{{$invitation->status}}


</td>



</tr>


@endforeach



</table>



</div>



</x-app-layout>