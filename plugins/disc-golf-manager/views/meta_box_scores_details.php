<p>
    <label>Event: </label>
<?php echo $events; ?>
</p>

<p>
    <label>Division: </label>
<?php echo $divisions; ?>
</p>

<p>
    <label>Player: </label>
<?php echo $players; ?>
&nbsp;
&nbsp;
<?php if($initial_save): ?>
    <a href="post-new.php?post_type=disc_golf_players&redirect=score" class="add_new_player">Add New Player</a>
<?php else: ?>
    <a href="post-new.php?post_type=disc_golf_players&redirect=score-edit" class="add_new_player">Add New Player</a>
<?php endif; ?>
</p>

<div id="disc_golf_player2">
<p>
    <label>Player 2: </label>
<?php echo $players2; ?>
&nbsp;
&nbsp;
<?php if($initial_save): ?>
    <a href="post-new.php?post_type=disc_golf_players&redirect=score2" class="add_new_player">Add New Player</a>
<?php else: ?>
    <a href="post-new.php?post_type=disc_golf_players&redirect=score2-edit2" class="add_new_player">Add New Player</a>
<?php endif; ?>
</p>
</div>

<p>
    <label>W1: </label>
    <input type="text" name="r1" value="<?php echo esc_attr($r1); ?>">
</p>

<p>
    <label>W2: </label>
    <input type="text" name="r2" value="<?php echo esc_attr($r2); ?>">
</p>

<p>
    <label>W3: </label>
    <input type="text" name="r3" value="<?php echo esc_attr($r3); ?>">
</p>

<p>
    <label>W4: </label>
    <input type="text" name="r4" value="<?php echo esc_attr($r4); ?>">
</p>

<p>
    <label>W5: </label>
    <input type="text" name="r5" value="<?php echo esc_attr($r5); ?>">
</p>

<p>
    <label>W6: </label>
    <input type="text" name="r6" value="<?php echo esc_attr($r6); ?>">
</p>

<!--<p>-->
<!--    <label>W7: </label>-->
<!--    <input type="text" name="r7" value="--><?php //echo esc_attr($r7); ?><!--">-->
<!--</p>-->
<!---->
<!--<p>-->
<!--    <label>W8: </label>-->
<!--    <input type="text" name="r8" value="--><?php //echo esc_attr($r8); ?><!--">-->
<!--</p>-->
<!---->
<!--<p>-->
<!--    <label>W9: </label>-->
<!--    <input type="text" name="r9" value="--><?php //echo esc_attr($r9); ?><!--">-->
<!--</p>-->
<!---->
<!--<p>-->
<!--    <label>W10: </label>-->
<!--    <input type="text" name="r10" value="--><?php //echo esc_attr($r10); ?><!--">-->
<!--</p>-->
<!---->
<!--<p>-->
<!--    <label>W11: </label>-->
<!--    <input type="text" name="r11" value="--><?php //echo esc_attr($r11); ?><!--">-->
<!--</p>-->
<!---->
<!--<p>-->
<!--    <label>W12: </label>-->
<!--    <input type="text" name="r12" value="--><?php //echo esc_attr($r12); ?><!--">-->
<!--</p>-->

<!--<p>-->
<!--    <label>Winnings: </label>-->
<!--    <input type="text" name="winnings" value="--><?php //echo esc_attr($winnings); ?><!--">-->
<!--</p>-->

<p>
    <label>Play-off Winner: </label>
    <select name="playoff_winner">
    <option value="No" <?php if($playoff_winner != 'No') echo 'selected'; ?>>No</option>
	<option value="Yes" <?php if($playoff_winner == 'Yes') echo 'selected'; ?>>Yes</option>
    </select>
</p>

<script>
window.disc_golf_events = JSON.parse('<?php echo $json; ?>');
console.log(JSON.parse('<?php echo $json; ?>'));
window.disc_golf_doubles_events = JSON.parse('<?php echo $json_doubles_events; ?>');

<?php if($initial_save): ?>
window.disc_golf_initial_save = true;
<?php else: ?>
window.disc_golf_initial_save = false;
window.disc_golf_post_id = '<?php echo $post_id; ?>';
<?php endif; ?>

</script>
