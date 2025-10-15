(function(){
	const ready = (fn) => document.readyState !== 'loading' ? fn() : document.addEventListener('DOMContentLoaded', fn);
	ready(() => {
		const toggle = document.querySelector('.menu-toggle');
		const nav = document.querySelector('.primary-nav');
		if (toggle && nav){
			toggle.style.display = 'inline-block';
			toggle.addEventListener('click', ()=>{
				nav.classList.toggle('open');
			});
		}
	});
})();
