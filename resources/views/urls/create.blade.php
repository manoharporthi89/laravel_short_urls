<x-app-layout>


<h2>

Create Short URL

</h2>




<form 
method="POST"
action="{{route('urls.store')}}"
>


@csrf



<input
type="url"
name="original_url"
placeholder="Enter URL"
required
>


<br><br>




<button>

Generate Short URL

</button>




</form>



</x-app-layout>