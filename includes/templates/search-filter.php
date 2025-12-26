
<section class="ws-filter">
	<aside class="ws-categories">
		<ul x-data>
			<template x-for="catItem in $store.wsFilter.categories">
				<li><a href="#" x-text="catItem.name" @click="(e) => $store.wsFilter.onCategorySearch(e, catItem.id);"></a></li>
			</template>
		</ul>
	</aside>
	<div class="ws-form-and-items">
		<template x-if="$store.wsFilter.loading" x-transition:fade x-data>
			<div class="ws-loader" >
				<span class="ws-spin-loader"></span>
			</div>
		</template>
		
		<div class="ws-filter-form" x-data>
			<input type="text" placeholder="Search" @keyup="$store.wsFilter.onSearchInput($event)" x-model="$store.wsFilter.searchInput">
		</div>
		<div class="ws-filter-items" x-data>
			<template x-for="item in $store.wsFilter.data">
				<div class="ws-filter-item">
					<a x-bind:href="item.link" x-html="item.image"></a>
					<h3>
						<a x-bind:href="item.link" x-html="item.name"></a>
					</h3>
					<p x-html="item.price"></p>
				</div>
			</template>
			<template x-if="!$store.wsFilter.loading && $store.wsFilter.data.length === 0">
				<div class="ws-no-results">
					<?php _e("No results found.", "ws-filter"); ?>
				</div>
			</template>
		</div>
	</div>
</section>

<script>
	document.addEventListener('alpine:init', () => {
		Alpine.store('wsFilter', {
			init() {
				this.getItems();
				this.getCategories();
			},
			data: [],
			categories: [],
			searchInput: "",
			searchTimer: null,
			searchCatItemId: "",
			loading: false,
			getItems() {
				this.loading = true;
				let url = WS_filter.ajax_url + "?action=ws_filter_get_search_items&search=" + this.searchInput + "&cat_id=" + this.searchCatItemId;
				fetch(url).then((response) => response.json()).then((response) => {
					this.data = response.data;
					this.loading = false;
				});
			},
			getCategories(){
				let url = WS_filter.ajax_url + "?action=ws_filter_get_categories";
				fetch(url).then((response) => response.json()).then((response) => {
					console.log(response);
					this.categories = response;
				});
			},
			onSearchInput(event) {

				window.clearTimeout(this.searchTimer);

				let searchTerm = String( event.target.value ).trim();
				if(searchTerm.length < 3) {
					return;
				}

				this.searchTimer = window.setTimeout(() => {
					this.getItems();
				}, 1000);

			},
			onCategorySearch(event, categoryId){
				event.preventDefault();
				this.searchCatItemId = categoryId;
				this.getItems();
			}
		});
	});
</script>