		<!-- <div id="footer" class="footer-wrap py-5" style="margin-left:4.5rem;"> -->
		<div id="footer" class="footer-wrap py-5">
			<div class="container">
				<div class="row">
					<div class="col-12 text-center">
						© EasyDigitalGroup Srl
					</div>
				</div>
			</div>
		</div>

		<!-- Optional JavaScript -->
		<!-- jQuery first, then Popper.js, then Bootstrap JS -->
		<!-- <script src="<?php //bloginfo('template_url');?>/js/jquery.min.js"></script> -->
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
		<script>
			const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
			const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl))
		</script>
		<!-- COMANDI PERSONALIZZATI -->
		<script src="<?php bloginfo('template_url');?>/js/comandi.js"></script>
		<!-- LIGHTBOX -->
		<script src="<?php bloginfo('template_url');?>/lightbox/lightbox.js"></script>

		<?php wp_footer(); ?>
	</body>
</html>