 
<?php
use Illuminate\Support\Str;
?>
 <aside class="side-bar">

  <?php  if($MenuSidebar ?? null): ?>
 <!-- Catogires widget -->
                            <div class="widget">
                                <h3 class="secondry-heading">Categories</h3>
                                <ul class="categories-widget">
                                    <?php  echo $MenuSidebar ?? null; ?> 
                                  
                                </ul>
                            </div>
                            <!-- Catogires widget -->
<?php  endif; ?> 

                  <!-- facebook widget --> 
                                <div class="widget">
                                    <h3 class="secondry-heading">Suivez-nous</h3>
                                   <div class="fb-page" data-href="<?php echo setting('site.SocialFacebook'); ?>" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true" data-show-posts="false"> </div>
                                </div> 
                            <!-- facebook widget -->

                          
                            
                             <?php
                     if(isset($lastnews) && count($lastnews))
                        {
 
                            ?>
                            <!-- News Widget --> 
                                <div class="widget">
                                    <h3 class="secondry-heading">Derni&egrave;res news</h3>
                                    <div class="horizontal-tabs-widget">
 
          
                                        <!-- Tab panes -->
                                        <div class="horizontal-tab-content tab-content">
                                            <div class="tab-pane fade active in" id="week">
                                                <ul class="post-wrap-list">
                                                    <?php  
                        foreach($lastnews as $data)
                        {
                             
                            $title=Str::limit($data->title,60); 
                            $libelle=Str::limit(strip_tags($data->body),200); 
                             ?>
                                                    <li class="post-wrap small-post">
                                                        <div class="post-thumb">
                                                          @if($data->image)<img src="{{ asset('storage/app/public/'.$data->image) }}" alt="">@endif
                                                        </div>
                                                        <div class="post-content">
                                                            <h4><a href="<?php echo url('/'); ?>/actualites/<?php echo $data->slug; ?>"><?php echo stripslashes($title); ?></a></h4>
                                                            <ul class="post-meta">
                                                                <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($data->created_at));?></li>
                                                <li><i class="fa fa-eye"></i><?php echo $data->visites; ?></li> 
                                                            </ul>
                                                        </div>
                                                    </li>
                                                        <?php  
                        }
                            ?>
                                                   
                                                </ul>
                                            </div> 
                                         
                                        </div>
                                        <!-- Tab panes -->

                                    </div> 
                            </div>
                            <!-- News Widget -->


                             <?php
                     }
 
                            ?>
                           

                             <!-- Publicite widget --> 
                                <div class="widget">
                                    <h3 class="secondry-heading">Twitter Feed</h3>
                                    <div class="add">
                                     <a class="twitter-timeline" data-height="400" href="<?php echo setting('site.SocialTwitter'); ?>?ref_src=twsrc%5Etfw">Tweets by <?php if(setting('site.title')){ echo setting('site.title');} ?></a> <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
                                    </div>
                                </div> 
                            <!-- Publicite widget -->
                   <?php
                     if(isset($lastgalerie) && count($lastgalerie))
                        {
 
                            ?>
                            <!-- News Widget --> 
                                <div class="widget">
                                    <h3 class="secondry-heading">Derni&egrave;res galeries</h3>
                                    <div class="horizontal-tabs-widget">
 
          
                                        <!-- Tab panes -->
                                        <div class="horizontal-tab-content tab-content">
                                            <div class="tab-pane fade active in" id="week">
                                                <ul class="post-wrap-list">
                                                    <?php  
                        foreach($lastgalerie as $data)
                        {
                             
                            $title=Str::limit($data->title,60); 
                            $libelle=Str::limit(strip_tags($data->body),200);  
                            ?>
                                                    <li class="post-wrap small-post">
                                                        <div class="post-thumb">
                                                          @if($data->image)<img src="{{ asset('storage/app/public/'.$data->image) }}" alt="">@endif
                                                        </div>
                                                        <div class="post-content">
                                                            <h4><a href="<?php echo url('/'); ?>/galeries/<?php echo $data->slug; ?>"><?php echo stripslashes($title); ?></a></h4>
                                                            <ul class="post-meta">
                                                                <li><i class="fa fa-clock-o"></i><?php echo date('d-m-Y', strtotime($data->created_at));?></li>
                                                <li><i class="fa fa-eye"></i><?php echo $data->visites; ?></li> 
                                                            </ul>
                                                        </div>
                                                    </li>
                                                        <?php  
                        }
                            ?>
                                                   
                                                </ul>
                                            </div> 
                                         
                                        </div>
                                        <!-- Tab panes -->

                                    </div> 
                            </div>
                            <!-- News Widget -->


                             <?php
                     }
 
                            ?>

 </aside>