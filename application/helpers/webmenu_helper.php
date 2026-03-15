<?php 
	if(!defined('BASEPATH')) exit('No direct script access allowed');
	if(!function_exists('maincategory_menu')) {
  		function maincategory_menu($where=array()){
            $CI = get_instance();
			$returnmenulist = array();
			// $maincategory_list = $CI->Master_model->getall_category($where);
			$maincategory_list = $CI->Master_model->getall_subcategoryup(array('t1.status'=>'1','t1.type'=>'simple'),'all');

			// echo PRE;print_r($maincategory_list);
            if(!empty($maincategory_list)){				
				foreach($maincategory_list as $key=>$catlist){
					$catid = $catlist['id'];
					$lowcatlist = $CI->Master_model->getall_lowcategoryup(array('t1.subcat_id'=>$catid,'t1.status'=>'1'));
					// echo PRE;print_r($lowcatlist);die;
					// $subcatlist = $CI->Master_model->getall_subcategory(array('t1.cat_id'=>$catid,'t1.status'=>'1','t1.type'=>'simple'),'all');
					//echo PRE;print_r($subcatlist);
					//$check_prodcount = $CI->Master_model->getcount_product($catid);
					//if($check_prodcount !=0){
						$returnmenulist[$key] = $catlist;
						// if(!empty($subcatlist)){
							// $returnmenulist[$key]['subcat'] = $subcatlist;
										$returnmenulist[$key]['subcat'] = $lowcatlist;
						// 	foreach($subcatlist as $skey=>$subcat){
						// 		$lowcatlist = $CI->Master_model->getall_lowcategory(array('t1.cat_id'=>$catid,'t1.subcat_id'=>$subcat['id'],'t1.status'=>'1'));
						// 		if(!empty($lowcatlist)){
						// 			$returnmenulist[$key]['subcat'][$skey]['lowcat'] = $lowcatlist;
						// 		}
						// 	}
						// }

						
					//}										
				}
				return $returnmenulist;
			}else{
				return false;
			}
		}
	}
	
?>