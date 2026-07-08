<x-app-layout>


<h2 class="text-2xl font-bold mb-6">

Admin Dashboard

</h2>


<div class="grid grid-cols-3 gap-5">



<a href="{{route('users.index')}}"
class="bg-white shadow rounded p-6">


<h3 class="font-bold">

Company Users

</h3>


<p>

Manage company users

</p>


</a>





<a href="{{route('invitations.index')}}"
class="bg-white shadow rounded p-6">


<h3 class="font-bold">

Invitations

</h3>


<p>

Invite Admin or Member

</p>


</a>






<a href="{{route('urls.index')}}"
class="bg-white shadow rounded p-6">


<h3 class="font-bold">

Short URLs

</h3>


<p>

Manage company URLs

</p>


</a>



</div>


</x-app-layout>