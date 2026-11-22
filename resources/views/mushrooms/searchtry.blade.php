<h3>Hello! Testing!</h3>
<form class="d-flex" action={{ route('mushrooms.search') }} method="GET">
    <!-- find by genus -->
    <select class="btn btn-secondary dropdown-toggle" name="searchName" aria-label="Default select example">
        <option selected value="">All Genus</option>
        <option value="Amanita">Amanita</option>
        <option value="Clitocybe">Clitocybe</option>
        <option value="Mycena">Mycena</option>
    </select>
    <select class="btn btn-secondary dropdown-toggle" name="searchEdible" aria-label="Default select example">
        <option selected value="">Edibility</option>
        <option value="p">Poisonous</option>
        <option value="e">Edible</option>
        <option value="i">Inedible</option>
    </select>
    <select class="btn btn-secondary dropdown-toggle" name="searchBruise" aria-label="Default select example">
        <option selected value="">Bruises</option>
        <option value="">All</option>
        <option value="0">Yes</option>
        <option value="1">No</option>
    </select>
    <select class="btn btn-secondary dropdown-toggle" name="searchSeason" aria-label="Default select example">
        <option selected value="">All Seasons</option>
        <option value="s">Spring</option>
        <option value="u">Summer</option>
        <option value="a">Autumn</option>
        <option value="w">Winter</option>
        <option value="w">Winter</option>
    </select>
    <select class="btn btn-secondary dropdown-toggle" name="searchHabitat" aria-label="Default select example">
        <option selected value="">All Habitats</option>
        <!-- grasses=g, leaves=l, meadows=m, paths=p, heaths=h, urban=u, waste=w, woods=d -->
        <option value="g">Grasses</option>
        <option value="l">Leaves</option>
        <option value="m">Meadows</option>
        <option value="p">Paths</option>
        <option value="h">Heaths</option>
        <option value="u">Urban</option>
        <option value="w">Waste</option>
        <option value="d">Woods</option>
    </select>
    <select class="btn btn-secondary dropdown-toggle" name="searchSporePrintColor" aria-label="Default select example">
        <option selected value="">Spore Print Colors</option>
        <!-- brown=n, buff=b, gray=g, green=r, pink=p,purple=u, red=e, white=w, yellow=y, blue=l, orange=o,  black=k -->
        <!-- <option value="e">Red</option> -->
        <!-- <option value="o">Orange</option> -->
        <option value="y">yellow</option>
        <option value="r">Green</option>
        <!-- <option value="l">Blue</option> -->
        <option value="u">Purple</option>
        <option value="p">Pink</option>
        <option value="k">Black</option>
        <option value="g">Gray</option>
        <option value="w">White</option>
        <option value="n">Brown</option>
        <!-- <option value="b">buff</option> -->
    </select>

    

    <!-- works but doesn't change on subsequent ones. Fix later -->
    <!-- only works when all dropdowns are filled -->
    <button class="btn btn-outline-success" type="submit">Search</button>
</form>