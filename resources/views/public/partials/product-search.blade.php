
<form method="GET" action="{{ $action }}" class="filters" role="search">
    <label for="filter-q" class="visually-hidden">Cari nama produk</label>
    <div class="search-bar">
        <i class="bi bi-search search-bar__icon" aria-hidden="true"></i>
        <input type="search" id="filter-q" name="q" value="{{ $q }}" class="search-bar__input"
               placeholder="Cari nama produk..." maxlength="100">
        <button type="submit" class="btn btn-primary btn-sm search-bar__btn">Cari</button>
    </div>
</form>
