<form method="POST" action="{{ route('inquiry.store', 'contact') }}">
    @csrf
    <x-form.basic-fields />
    <textarea name="message" placeholder="Message"></textarea>
    <button type="submit">Send</button>
</form>
