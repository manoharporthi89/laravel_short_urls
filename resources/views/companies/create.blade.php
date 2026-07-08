<x-app-layout>


<h2 class="text-2xl font-bold mb-6">

Create Company

</h2>



<div class="bg-white shadow rounded p-6 max-w-xl">



<form 
method="POST"
action="{{route('companies.store')}}"
>


@csrf



<label class="font-bold">

Company Name

</label>



<input
type="text"
name="name"
class="border rounded p-2 w-full mt-2"
placeholder="Enter company name"
required
>



@error('name')


<p class="text-red-600">

{{$message}}

</p>


@enderror




<div class="mt-5">


<button
class="bg-black text-white px-5 py-2 rounded"
>

Save Company

</button>




<a
href="{{route('companies.index')}}"
class="ml-3"
>

Cancel

</a>


</div>




</form>



</div>



</x-app-layout>