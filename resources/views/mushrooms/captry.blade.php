<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
    Cap
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action={{ route('cap.search') }} method="GET">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- <input class="form-control me-2" name="searchName" type="search" placeholder="Search by name"
                        aria-label="Search"> -->

                    <p>This is the modal body</p>
                    <p>Filter for cap shape</p>
                    bell=b, conical=c, convex=x, flat=f, sunken=s, spherical=p, others=o
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" name="searchCapShape" type="checkbox" id="capShape1" value="b">
                        <label class="form-check-label" for="capShape1">Bell</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" name="searchCapShape" type="checkbox" id="capShape2" value="c">
                        <label class="form-check-label" for="capShape2">Conical</label>
                    </div>
                    <p>Filter for cap size</p>
                    <p>Filter for cap suriace</p>
                    <p>Filter for cap color</p>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </div>

            </form>



            <!-- <div class="modal-body">

                <p>This is the modal body</p>
                <p>Filter for cap shape</p>
                bell=b, conical=c, convex=x, flat=f, sunken=s, spherical=p, others=o
                <p>Filter for cap size</p>
                <p>Filter for cap suriace</p>
                <p>Filter for cap color</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Apply filter</button>
            </div> -->
        </div>
    </div>
</div>