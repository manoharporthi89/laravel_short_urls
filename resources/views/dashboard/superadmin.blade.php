<x-app-layout>


<h2 class="text-2xl font-bold mb-6">

SuperAdmin Dashboard

</h2>



<div class="grid grid-cols-3 gap-5">


<a href="{{route('companies.index')}}"
class="bg-white p-6 rounded shadow">

<h3 class="font-bold text-lg">

Companies

</h3>

<p>

Manage all companies

</p>

</a>




<a href="{{route('users.index')}}"
class="bg-white p-6 rounded shadow">

<h3 class="font-bold text-lg">

Users

</h3>

<p>

View system users

</p>

</a>





<a href="{{route('invitations.index')}}"
class="bg-white p-6 rounded shadow">

<h3 class="font-bold text-lg">

Invitations

</h3>

<p>

Invite company admins

</p>

</a>





<a href="{{route('urls.index')}}"
class="bg-white p-6 rounded shadow">

<h3 class="font-bold text-lg">

Short URLs

</h3>

<p>

View all company URLs

</p>

</a>


</div>


</x-app-layout>