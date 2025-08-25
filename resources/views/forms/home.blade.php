<form method="POST" action="{{ route('inquiry.store', 'home') }}">
    @csrf
    <x-form.basic-fields />
    <x-form.school-fields />
    <button type="submit">Send</button>
</form>
