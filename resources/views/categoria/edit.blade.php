<h1>Editar Categoria</h1>

<form action="{{ route('app.categories.update',$category->id )}}" method="POST">

@csrf
@method('PUT')


<input type="text" name="key" value="{{ $category->key }}">

<input type="text" name="name" value="{{ $category->name }}">

<textarea name="description">

{{ $category->description }}

</textarea>

<button type="submit">

Atualizar

</button>

</form>