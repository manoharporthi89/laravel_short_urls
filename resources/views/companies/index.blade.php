<x-app-layout>


<h2 class="text-2xl font-bold mb-6">

Companies

</h2>


<div class="bg-white shadow rounded p-6">


<div class="flex justify-between mb-5">


<h3 class="font-bold text-lg">

Company List

</h3>



<a
href="{{ route('companies.create') }}"
class="bg-black text-white px-4 py-2 rounded"
>

Create Company

</a>


</div>




<table class="w-full">


<thead>


<tr class="border-b bg-gray-100">


<th class="p-3 text-left">

ID

</th>



<th class="p-3 text-left">

Company Name

</th>



<th class="p-3 text-left">

Created Date

</th>




<th class="p-3 text-left">

Action

</th>


</tr>


</thead>




<tbody>



@forelse($companies as $company)



<tr class="border-b">


<td class="p-3">


{{ $company->id }}


</td>





<td class="p-3">


{{ $company->name }}


</td>





<td class="p-3">


{{ $company->created_at->format('d M Y') }}


</td>






<td class="p-3 flex gap-3">



<a
href="{{ route('companies.edit',$company) }}"
class="text-blue-600"
>

Edit

</a>





<form
method="POST"
action="{{ route('companies.destroy',$company) }}"
>


@csrf

@method('DELETE')



<button
onclick="return confirm('Delete company?')"
class="text-red-600"
>

Delete

</button>



</form>



</td>



</tr>




@empty



<tr>


<td
colspan="4"
class="p-5 text-center"
>


No companies found


</td>



</tr>



@endforelse




</tbody>



</table>



</div>



</x-app-layout>