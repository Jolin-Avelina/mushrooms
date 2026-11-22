<form class="d-flex" action={{ route('mushrooms.search') }} method="GET">
    <input class="form-control me-2" name="searchName" type="search" placeholder="Search by name" aria-label="Search">
    <button class="btn btn-outline-success" type="submit">Search</button>
</form>