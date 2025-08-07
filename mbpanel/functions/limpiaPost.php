<?php
	function filtrado($post) {
		$post=addslashes($post);
		$post=htmlspecialchars($post);
		return $post;
	}
?>