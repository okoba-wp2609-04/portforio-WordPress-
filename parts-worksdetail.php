<div class="detailText">



    <h2><?php echo SCF::get('works-title'); ?></h2>

    <?php 
    $worksdetail_text = SCF::get('works-text');
    foreach($worksdetail_text as $fields):
?>


    <h3><?php echo $fields['works-text-heading']; ?></h3>
    <p><?php echo $fields['works-text-detail']; ?></p>

    <?php endforeach; ?>

    
</div>