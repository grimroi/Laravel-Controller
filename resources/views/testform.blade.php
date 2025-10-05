<!-- resources/views/testform.blade.php -->
<form action="/testsubmit" method="POST">
    @csrf
    <button type="submit">Submit Test</button>
</form>
