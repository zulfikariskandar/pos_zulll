<h3>Add Category</h3>
<form action="{{ route('category.store') }}" method="POST">
    {{ csrf_field() }}
    <label>Name:</label>
    <input type="text" name="name">
    <br>
    @if ($errors->has('name'))
    <span>{{ $errors->first('name') }}</span>
    @endif
    <br>
    <label>Description:</label>
    <textarea name="description">{{ old('description') }}</textarea>
    <br>
    @if ($errors->has('description'))
    <span>{{ $errors->first('description') }}</span>
    @endif
    <br>
    <button type="submit">save</button>
</form>