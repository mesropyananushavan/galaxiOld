<div class="leftpanel">   
    <div class="logopanel" style="padding:0px !important; padding: 0px 0px 2px 0px !important; text-align: center;">
        <a href="index.php">            
            <div style="width:187px; margin: auto; height:47px;">
<!--                --><?//if($shop_admin){?>
<!--                   <img src="./images/upload/shops/--><?//=$shopLogo['logo']?><!--" width="100%" height="100%">-->
<!--                --><?//}else{?>
                    <img src="images/galaxy.png" width="100%" height="100%" >
<!--                --><?//}?>
            </div>

        </a>
    </div><!-- llpanel -->  
    <div class="leftpanelinner">
      <ul class="nav nav-pills nav-stacked nav-bracket">
        <?php
        foreach($sidebarArr as $key => $parent){
            if($permissions[$key]=="") continue;
            $hasChilds = isset($parent['submenu']);
            $activeSide = ($sidebar==$key || array_key_exists($sidebar,empty($parent['submenu'])?[]:$parent['submenu']));
            echo '<li class="'.($activeSide?'active':'').' '.($hasChilds?'nav-parent':'').'">';
            if($parent['title'] == 'Ծանուցումներ'){
            echo '<sup style="top: -5px !important; position: absolute; z-index: 1000;right: 9px;" class="badge style-danger">'.$newNot.'</sup>';
            }
            if($parent['href'] == 'birthdays.php'){
            echo '<sup style="top: 8px !important; position: absolute; z-index: 1000;right: 9px;" class="badge style-danger">'.$newbirthdays.'</sup>';
            }
            echo '<a href="'.$parent['href'].'"><i class="fa fa-'.$parent['icon'].'"></i> <span>'.$parent['title'].'</span></a>';
            if($hasChilds){
                echo '<ul class="children" '.($activeSide?'style="display:block"':'').'>';
                foreach ($parent['submenu'] as $href => $title) {
                    echo '<li class="'.($sidebar==$href?'active':'').'">';
                    if($href == 'change_type'){
                        echo '<sup style="top: 17px !important; position: relative; z-index: 1000; left: 6px;" class="badge style-danger">'.$newType['count'].'</sup>';
                    }
                    if($href == 'blocking'){
                        echo '<sup style="top: 17px !important; position: relative; z-index: 1000; left: 6px;" class="badge style-danger">'.$newblocking['count'].'</sup>';
                    }                    
                    echo '<a href="'.$href.'.php"><i class="fa fa-caret-right"></i>'.$title.'</a></li>';
                }
                echo '</ul>';
            }
            echo '</li>';
        }
        ?>
      </ul>
    </div><!-- leftpanelinner -->
</div>