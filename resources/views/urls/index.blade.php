<x-app-layout>


<h2 class="text-2xl font-bold mb-6">

Short URLs

</h2>



<div class="bg-white shadow rounded p-6">



<div class="flex justify-between mb-5">



<h3 class="font-bold text-lg">

URL List

</h3>





@if(auth()->user()->role!="SuperAdmin")


<a
href="{{route('urls.create')}}"
class="bg-black text-white px-4 py-2 rounded"
>


Create Short URL


</a>


@endif




</div>








<table class="w-full">



<thead>



<tr class="border-b bg-gray-100">



<th class="p-3 text-left">

Original URL

</th>




<th class="p-3 text-left">

Short URL

</th>




<th class="p-3 text-left">

Created By

</th>





<th class="p-3 text-left">

Company

</th>





<th class="p-3 text-left">

Visits

</th>





<th class="p-3 text-left">

Created Date

</th>




</tr>



</thead>








<tbody>




@forelse($urls as $url)





<tr class="border-b">






<td class="p-3">


<a
href="{{$url->original_url}}"
target="_blank"
class="text-blue-600"
>


{{ Str::limit($url->original_url,40) }}


</a>



</td>









<td class="p-3">



<a
href="{{url('/s/'.$url->short_code)}}"
target="_blank"
class="text-blue-600"
>



{{url('/s/'.$url->short_code)}}



</a>




</td>









<td class="p-3">



{{$url->user?->name ?? '-'}}



</td>









<td class="p-3">



{{$url->company?->name ?? '-'}}



</td>










<td class="p-3">



<span class="bg-gray-200 px-3 py-1 rounded">


{{$url->visits}}


</span>



</td>









<td class="p-3">


{{$url->created_at->format('d M Y')}}


</td>






</tr>








@empty





<tr>



<td
colspan="6"
class="p-5 text-center text-gray-500"
>


No short URLs created


</td>




</tr>





@endforelse







</tbody>




</table>





</div>





</x-app-layout>