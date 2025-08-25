<form method="POST" action="{{ route('inquiry.store', 'program') }}">
    @csrf
    <x-form.basic-fields />
    <x-form.school-fields />
    <input type="date" name="date_of_birth" placeholder="Date of Birth">
    <button type="submit">Send</button>
</form>
