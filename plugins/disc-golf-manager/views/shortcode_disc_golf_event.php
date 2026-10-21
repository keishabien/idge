<?php if ( $show_event ):
	$event_id = $_GET['event'];
	?>

    <div id="disc_golf_event">

        <div class="event-header">
            <div>
                <h2>Date</h2>
                <h3>
					<?php echo $date .
                               "<br>" . $time; ?>
                </h3>
            </div>
			
			<?php if ( trim( $location ) ):
				?>
                <div>
                    <h2>Location</h2>
					
					<?php
					if ( $course_name && $map ) { ?>
                        <h3><a href="<?php echo $map ?>" target="_blank"><?php echo $course_name; ?></a></h3>
					
					<?php } else { ?>
                        <h3><?php echo $course_name; ?></h3>
					<?php }
					?>

                    <h3><?php echo $location; ?></h3>
                </div>
			<?php endif;
			?>
			
			<?php //if($tournament_director):
			?>
            <!--<div>-->
            <!--	<label>Tournament Director</label>-->
            <!--	<span>--><?php //echo $tournament_director;
			?><!--</span>-->
            <!--</div>-->
			<?php //endif;
			if ( $btn_one_txt && $btn_one_url || $btn_two_txt && $btn_two_url ) {
			    echo '<div>';
				if ( $btn_one_txt && $btn_one_url ) { ?>
                        <a href="<?php echo $btn_one_url ?>" target="_blank" class="green">
							<?php echo $btn_one_txt ?> <i class="fas fa-external-link-alt"></i>
                        </a>
				<?php }
				if ( ! empty( $btn_two_txt ) && ! empty( $btn_two_url ) ) { ?>
                    
                        <a href="<?php echo $btn_two_url ?>" target="_blank" class="green">
							<?php echo $btn_two_txt ?> <i class="fas fa-external-link-alt"></i>
                        </a>
					<?php
				}
				echo '</div>';
			}
			?>
        </div>

        <div class="event-details">
            <h3>Details</h3>
            <!--        <a href="#" class="show_details show">Show Details</a><a href="#" class="hide_details">Hide Details</a>-->
			<?php
			
			$featured_player = get_field( 'featured_player', $event_id );
			if ( $featured_player ): ?>

                <div class="featured-player">
                    <h4>Featured Player:
						<?php echo $featured_player; ?>

                    </h4>
                </div>
			<?php endif; ?>
            <div class="details show">
                <p>
					<?php if ( $details ): ?>
						<?php echo $details; ?>
					<?php endif;
					
					if($total_players > 0){
					  echo "Total players: ".$total_players;
                    }
					?>
                </p>
	
	            <?php //endif;
	            if ( $btn_three_txt && $btn_three_url) {
		            echo '<div>';
		            if ( $btn_three_txt && $btn_three_url ) { ?>
                        <a href="<?php echo $btn_three_url ?>" target="_blank" class="green">
				            <?php echo $btn_three_txt ?> <i class="fas fa-external-link-alt"></i>
                        </a>
		            <?php }
		            echo '</div>';
	            }
	            ?>
            </div>
        </div>

    </div>
<?php endif;


if (!empty($_GET['event']) && $_GET['event'] !== '404'){?>
<!--<div id="disc_golf_filters">-->
<!--</div>-->
<!--<div id="disc_golf_tables">-->
<!--</div>-->
<?php } ?>
<script>
    window.disc_golf_event = JSON.parse('<?php echo $json_event; ?>');
    window.disc_golf_events = JSON.parse('<?php echo $json_events; ?>');
    console.log('<?php echo get_post_meta( $_GET['event'], 'btn_one_txt', true ); ?>');
    window.disc_golf_event_base_url = '<?php echo $event_base_url; ?>';
    window.disc_golf_player_base_url = '<?php echo $player_base_url; ?>';

</script>
