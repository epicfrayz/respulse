export default function bossSearch() {
    const inputSearch = document.querySelector(".js-search-boss");

    if(inputSearch) {
        inputSearch.addEventListener("input", function(event) {
            event.stopPropagation();
            event.preventDefault();

            const searchQuery = new RegExp(event.target.value);
            let bosses = document.querySelectorAll(".js-container-boss");

            if(searchQuery) {
                bosses.forEach(function(item) {
                    const name = item.dataset.name.toLowerCase();
                    if ( !searchQuery.exec(name) ) {
                        item.classList.add('hide');
                    } else {
                        item.classList.remove('hide');
                    }
                });
            } else {
                bosses.forEach(function(item) {
                    item.classList.remove('hide');
                });
            }

        });

    }
    
}