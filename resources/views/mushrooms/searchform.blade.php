@extends('layouts.app')

@section('title', 'Mushrooms')
@section('content')

    <!-- add padding and margins later -->

    <form>
        <h3>Try to Find a Mushroom</h3>
        <h4>General Info</h4>
        <!-- make into dropdown -->

        <div class="mb-3">
            <label for="mushroomName" class="form-label">Mushroom Name</label>
            <input type="mushroomName" class="form-control" id="mushroomName" aria-describedby="emailHelp"
                placeholder="As close as you can remember it">

            <div class="container text-left">
                <div class="row align-items-start">
                    <div class="col">
                        <p>Edibility</p>
                        <!-- possible values, p, e, i -->
                        <input type="radio" id="age1" name="age" value="30">
                        <label for="age1">Poisonous</label><br>
                        <input type="radio" id="age2" name="age" value="60">
                        <label for="age2">Edible</label><br>
                        <input type="radio" id="age3" name="age" value="60">
                        <label for="age2">Don't remember</label><br>
                    </div>
                    <div class="col">
                        <p>Does it bruise or bleed when pressed?</p>
                        <!-- true false -->
                        <input type="radio" id="age1" name="age" value="30">
                        <label for="age1">Yes</label><br>
                        <input type="radio" id="age2" name="age" value="60">
                        <label for="age2">No</label><br>
                        <input type="radio" id="age3" name="age" value="60">
                        <label for="age2">Don't remember</label>
                    </div>
                    <div class="col">
                        <p>spore_print</p>
                        <!-- true false -->
                        <!-- brown=n, buff=b, gray=g, green=r, pink=p,purple=u, red=e, white=w, yellow=y, blue=l, orange=o,  black=k -->
                        <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                        <label for="vehicle1">brown</label><br>
                        <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                        <label for="vehicle1">buff</label><br>
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle3">gray</label><br>
                        <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                        <label for="vehicle1">green</label><br>
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle3">purple</label><br>
                        <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                        <label for="vehicle1">red</label><br>
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle3">white</label><br>
                        <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                        <label for="vehicle1">yellow</label><br>
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle1">blue</label><br>
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle3">orange</label><br>
                        <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                        <label for="vehicle1">black</label><br>
                    </div>
                    <div class="col">
                        <p>habitat</p>
                        <!-- in AND mode-->
                        <!-- grasses=g, leaves=l, meadows=m, paths=p, heaths=h, urban=u, waste=w, woods=d -->
                        <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                        <label for="vehicle1">grasses</label><br>
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle2">leaves</label><br>
                        <input type="checkbox" id="vehicle3" name="vehicle3" value="Boat">
                        <label for="vehicle3">meadows</label><br>
                        <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                        <label for="vehicle1">paths</label><br>
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle2">heaths</label><br>
                        <input type="checkbox" id="vehicle3" name="vehicle3" value="Boat">
                        <label for="vehicle3">urban</label><br>
                        <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                        <label for="vehicle1">waste</label><br>
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle2">woods</label><br>
                    </div>
                    <div class="col">
                        <p>season</p>
                        <!-- spring=s, summer=u, autumn=a, winter=w -->
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle2">spring</label><br>
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle2">summer</label><br>
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle2">autumn</label><br>
                        <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                        <label for="vehicle2">winter</label><br>

                    </div>
                </div>
            </div>

            <!-- <p>enrichable</p> -->
            <!-- not needed -->

            <!-- <h3>Cap</h3> -->
            <!-- 1. cap-diameter (m): float number(s) in cm
                                                                                                                                                two values=min max, one value=mean -->
            <!-- <p>Cap Diameter</p>
                            <label for="quantity">Cap Diameter Min</label>
                            <input type="number" id="quantity" name="quantity">
                            <label for="quantity">Cap Diameter Max</label>
                            <input type="number" id="quantity" name="quantity"> -->

            <!-- 2. cap-shape (n): bell=b, conical=c, convex=x, flat=f,
                                                                                                                                                sunken=s, spherical=p, others=o -->
            <!-- <p>Cap Shape</p>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">bell</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">conical</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">convex</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">flat</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">sunken</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">spherical</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">others</label><br> -->

            <!-- <p>Cap Surface</p> -->
            <!-- 3. cap-surface (n): fibrous=i, grooves=g, scaly=y, smooth=s, dry=d,
                                                                                                                                                shiny=h, leathery=l, silky=k, sticky=t,
                                                                                                                                                wrinkled=w, fleshy=e -->
            <!-- <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">fibrous</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">grooves</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">scaly</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">smooth</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">dry</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">shiny</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">leathery</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">silky</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">sticky</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">wrinkled</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle2">fleshy</label><br> -->

            <!-- <p>Cap Colour</p> -->
            <!-- 4. cap-color (n): brown=n, buff=b, gray=g, green=r, pink=p,purple=u, red=e, white=w, yellow=y, blue=l,orange=o, black=k -->
            <!-- <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">brown</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">buff</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">gray</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">green</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">purple</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">red</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">white</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">yellow</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle1">blue</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">orange</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">black</label><br> -->

            <!-- <h3>Gill</h3> -->
            <!-- 6. gill-attachment (n): adnate=a, adnexed=x, decurrent=d, free=e,
                                                                        sinuate=s, pores=p, none=f, unknown=? -->
            <!-- <p>Gill attachment</p>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">adnate</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">adnexed</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">decurrent</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">free</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">sinuate</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">pores</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">none</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">unknown</label><br> -->

            <!-- <p>Gill Spacing</p> -->
            <!-- 7. gill-spacing (n): close=c, distant=d, none=f -->
            <!-- <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">close</label><br>
                            <input type="radio" id="age2" name="age" value="60">
                            <label for="age2">distant</label><br>
                            <input type="radio" id="age3" name="age" value="60">
                            <label for="age2">none</label><br> -->

            <!-- 8. gill-color (n): see cap-color + none=f -->
            <!-- <p>Gill Colour</p>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">brown</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">buff</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">gray</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">green</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">purple</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">red</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">white</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">yellow</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle1">blue</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">orange</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">black</label><br> -->
            <!-- 
                            <h3>Ring</h3>
                            <p>Has Ring?</p> -->
            <!-- 16. has-ring (n): ring=t, none=f -->
            <!-- <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">Yes</label><br>
                            <input type="radio" id="age2" name="age" value="60">
                            <label for="age2">No</label><br>
                            <input type="radio" id="age3" name="age" value="60">
                            <label for="age2">Don't remember</label><br> -->

            <!-- <p>Ring Type</p> -->
            <!-- 17. ring-type (n): cobwebby=c, evanescent=e, flaring=r, grooved=g,
                                                             large=l, pendant=p, sheathing=s, zone=z, scaly=y, movable=m, none=f, unknown=? -->
            <!-- <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">cobwebby</label><br>
                            <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">evanescent</label><br>
                            <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">flaring</label><br>
                            <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">grooved</label><br>
                            <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">large</label><br>
                            <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">pendant</label><br>
                            <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">sheathing</label><br>
                            <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">zone</label><br>
                            <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">scaly</label><br>
                            <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">movable</label><br>
                            <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">none</label><br>
                            <input type="radio" id="age1" name="age" value="30">
                            <label for="age1">unknown</label><br> -->

            <!-- <p>Ring Color</p>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">brown</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">buff</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">gray</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">green</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">purple</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">red</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">white</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">yellow</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle1">blue</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">orange</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">black</label><br> -->

            <!-- 
                            <h3>Stem</h3>
                            <p>Stem Height</p> -->
            <!-- 9. stem-height (m): float number(s) in cm two values=min max, one value=mean -->
            <!-- <label for="quantity">Stem Height Min</label>
                            <input type="number" id="quantity" name="quantity">
                            <label for="quantity">Stem Height Max</label>
                            <input type="number" id="quantity" name="quantity"> -->

            <!-- <p>Stem Width</p> -->
            <!-- 10. stem-width (m): float number(s) in mm two values=min max, one value=mean -->
            <!-- <label for="quantity">Stem Height Min</label>
                            <input type="number" id="quantity" name="quantity">
                            <label for="quantity">Stem Height Max</label>
                            <input type="number" id="quantity" name="quantity"> -->

            <!-- <p>Stem Root</p> -->
            <!-- 11. stem-root (n): bulbous=b, swollen=s, club=c, cup=u, equal=e,  rhizomorphs=z, rooted=r -->
            <!-- <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">bulbous</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">swollen</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">club</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">cup</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">equal</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">rhizomorphs</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">rooted</label><br> -->

            <!-- <p>Stem Surface</p> -->
            <!-- 12. stem-surface (n): see cap-surface + none=f -->
            <!-- <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">brown</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">buff</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">gray</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">green</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">purple</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">red</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">white</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">yellow</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle1">blue</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">orange</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">black</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">none</label><br> -->


            <!-- <p>Stem Color</p> -->
            <!-- 13. stem-color (n): see cap-color + none=f -->
            <!-- <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">brown</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">buff</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">gray</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">green</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">purple</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">red</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">white</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">yellow</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle1">blue</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">orange</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">black</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">none</label><br> -->

            <!-- <h3>Veil</h3>
                            <p>Veil Type</p> -->
            <!-- 14. veil-type (n): partial=p, universal=u -->
            <!-- <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">universal</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">unknown</label><br> -->

            <!-- <p>Veil Color</p> -->
            <!-- 15. veil-color (n): see cap-color + none=f -->
            <!-- <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">brown</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">buff</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">gray</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">green</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">purple</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">red</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">white</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">yellow</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle1">blue</label><br>
                            <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                            <label for="vehicle3">orange</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">black</label><br>
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1">none</label><br> -->

            <!-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> -->
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection