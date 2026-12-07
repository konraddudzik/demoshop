<div class="catlistwrap">
    <div class="wrapper">
        <div class="blog__query--cats bq__cats">
            <div class="blog__query--category bq__cats--row">
            <?php $categories = get_categories(); 
                $categories2 = get_the_category();
                $category_id = $categories2[0]->cat_ID;
                
                ?>

                <div class="cat-list">
                     
                    <?php foreach($categories as $index => $category) : ?>
                        <?php if ($category->term_id != "33") { ?>
                            <?php if ($category_id == $category->term_id){ ?>
                                <div class="catli active">
                            <?php } else { ?>
                                <div class="catli">
                            <?php } ?>
                                        <?php $term_link = get_term_link( $category->term_id ); ?>
                                    <a href="<?php echo $term_link;?>" class="cat-list_item" data-slug="<?php echo $category->term_id ; ?>">
                                        <?php echo $category->name; ?>
                                    </a>
                                </div>
                        <?php } ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>