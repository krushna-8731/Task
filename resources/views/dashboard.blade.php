@include('bs')

<div class="container">
    <div class="row">
        <div class="col">
            <h4>Welcome to {{ Auth::user()->name }}</h4>

        </div>
    </div>

</div>