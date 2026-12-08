<div class="bg-white p-6 rounded-xl shadow-sm">

@if(isset($title))
<h3 class="text-lg font-semibold mb-4">
{{ $title }}
</h3>
@endif

{{ $slot }}

</div>