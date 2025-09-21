/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Isset
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_isset(variable = '', id = '', defaultValue = '') {
 
    function validate(val='') {
        if (val === "undefined" || typeof val === 'undefined' || val === null) {
            return '';
        } else if (val === 0) {
            return 0;
        } else if (val === '0') {
            return '0';
        } else {
            return val;
        }
    }

	if (id) {
		if(variable && typeof variable[id] !== 'undefined'){
      	  return  validate(variable[id]) ? validate(variable[id]) : defaultValue;
 		}else{
      	  return defaultValue;
		}
    } else {
        const validatedValue = validate(variable);
        return validatedValue !== '' ? validatedValue : defaultValue;
    }
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Empty
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_empty(variable = '', id = '', defaultValue = '') {
 
    function validate_empty(val='') {
        if (val === "undefined" || typeof val === 'undefined' || val === null) {
            return '';
        
        } else {
            return val;
        }
    }

     if (id) {
		if(variable && typeof variable[id] !== 'undefined'){
      	  return validate_empty(variable[id]) ? validate_empty(variable[id]) : defaultValue;
		}else{
      	  return defaultValue;
		}
    } else {
		 const validatedValue = validate_empty(variable);
        return validatedValue !== '' ? validatedValue : defaultValue;
     }
}

 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Isset Object
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_isset_object(variable='') {
	if (variable === "undefined") {
		return '';
	} else if (variable === undefined) {
		return '';
	} else if (variable === null) {
		return '';
 	} else if (variable === 0) {
		return 0;
	} else if (variable === '0') {
		return '0';
	} else {
		return variable;
	}
} 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Numeric
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 function vb_is_numeric(value='') {
	if(!isNaN(value)){
		return value;   
	}else{
		return '';
	}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Item Css
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_item_css($element='',$item_css='' ) {
	var $css="";
	if(vb_isset($item_css)){
		$css+= $element +'{'+$item_css+'}';
	}
 	return $css;	
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Tablet Css
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_tablet_css($item_css='' ) {
	var $css="";
	if(vb_isset($item_css)){
		$css+= '@media (max-width: 1024px) and  (min-width: 768px) {'+$item_css+'}';
	}
	return vb_isset($css);
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Mobile Css
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_mobile_css($item_css='' ) {
	var $css="";
	if(vb_isset($item_css)){
		$css+= '@media (max-width: 768px) {'+$item_css+'}';
	}
	return vb_isset($css);
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	  Var
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var($name='', $data='', $id='',$important='') {
	var $css = "";
 	if (vb_isset($data[$id])) {
		var $css_important = vb_empty($important)? ' !important':'';
		$css += $name + ':' + $data[$id] + $css_important+';';
	}
 	return $css;
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Unit
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_unit($name = '', $data = {}, $id = '', $unit = 'px', $important = '', $line_height = '') {
	var $css = '';

	if (!vb_isset($data,$id)) return $css;

	var $value = $data[$id];
	var $css_important = $important ? ' !important' : '';

	if ($line_height !== '') {
		if ($unit === 'em') $unit = '';
		if (parseInt($value) < 10) return $css;
	}

	$css = $name + ':' + $value + $unit + $css_important + ';';
	return $css;
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Size
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 function vb_var_size($name='',$data={},$id='',$unit='px',$important='',$line_height='') {
 	var $css = '';

	if (!vb_isset($data,$id)) return $css;

	var $value = $data[$id];
	var $size = (typeof $value === 'object') ? (vb_isset($value, 'size') ? $value['size'] : '') : $value;
	$unit = (typeof $value === 'object' && vb_isset($value, 'unit')) ? $value['unit'] : $unit;

	if (!vb_is_numeric($size)) return $css;

	if ($line_height !== '') {
		if ($unit === 'em') $unit = '';
		if (parseFloat($size) > 10) return $css;
	}

	var $css_important = $important ? ' !important' : '';
	$css = $name + ':' + $size + $unit + $css_important + ';';

	
	return vb_isset($css);
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Image
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_image($data='',$id='') {
    var css = "";
	if(vb_isset($data[$id])){
        var id_val='';
        var url_val='';
		var $image= $data[$id];

        if (typeof $image === 'object') {
            id_val = $image.id;
            url_val = $image.url;
        } else {
            id_val = $image;
            url_val = '';
        }
		var image_url =url_val;

		//if (id.includes('http')) {  
        //    image_url = id_val;
       // } else { 
       //     image_url = url_val;
       // }

        if (image_url !== "") {
            css += "url('" + image_url + "')";
        }
    }

    return css;
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	removeEmptyValues
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 function vb_removeEmptyValues(obj) {
    const newObj = {};
    for (const [key, value] of Object.entries(obj)) {
        if (value !== null && value !== undefined && value !== '' && 
            !(Array.isArray(value) && value.length === 0) && 
            !(typeof value === 'object' && Object.keys(value).length === 0)) {
            newObj[key] = value;
        }
    }
    return newObj;
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Gradient
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_gradient($data='',$id='') {
 	var $css='';
   	if(vb_isset($data[$id])){
		var gradient_color=$data[$id];
  
   		var orientation=gradient_color.orientation;
   		delete gradient_color['orientation'];

		gradient_color =vb_removeEmptyValues(gradient_color);
 			
		if (Object.keys(gradient_color).length > 1) {
			var gradientString = '';
			if (orientation === 'diagonal') {
				gradientString = 'linear-gradient(-225deg, ';
			} else if (orientation === 'diagonal-bottom') {
				gradientString = 'linear-gradient(45deg, ';
			} else if (orientation === 'vertical') {
				gradientString = 'linear-gradient(to bottom, ';
			} else if (orientation === 'radial') {
				gradientString = 'radial-gradient(circle, ';
			} else {
				gradientString = 'linear-gradient(to right, ';
			} 
			var keys = Object.keys(gradient_color);
			for (var i = 0; i < keys.length; i++) {
				gradientString += gradient_color[keys[i]];
				if (i !== keys.length - 1) {
					gradientString += ', ';
				}
			}
				 
			gradientString += ')';
				
			$css+= gradientString;
		} 
			 
	}
	
	return vb_isset($css);
 }
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Text Gradient
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_text_gradient($name='',$data='',$id='') {
 	var $css='';
   	if(vb_isset($data[$id])){
		var gradient_color=$data[$id];
		if(typeof gradient_color === 'object'){
			var orientation=gradient_color.orientation;
			delete gradient_color.orientation;
			
			gradient_color =vb_removeEmptyValues(gradient_color);
		
			if (Object.keys(gradient_color).length > 1) {
				var gradientString = '';
				if (orientation === 'diagonal') {
					gradientString = 'linear-gradient(-225deg, ';
				} else if (orientation === 'diagonal-bottom') {
					gradientString = 'linear-gradient(45deg, ';
				} else if (orientation === 'vertical') {
					gradientString = 'linear-gradient(to bottom, ';
				} else if (orientation === 'radial') {
					gradientString = 'radial-gradient(circle, ';
				} else {
					gradientString = 'linear-gradient(to right, ';
				} 
				
				var keys = Object.keys(gradient_color);
				for (var i = 0; i < keys.length; i++) {
					gradientString += gradient_color[keys[i]];
					if (i !== keys.length - 1) {
						gradientString += ', ';
					}
				} 
				gradientString += ')';
				$css+= $name+'-cr:'+gradient_color.first+';';
				$css+= $name+'-bg-img:'+ gradientString +' ;';
				$css+= $name+'-bg-clip:text ;';
				$css+= $name+'-txt-fl:transparent ;';
			}else{
				if(vb_isset(gradient_color.first)){
					$css+= $name+'-cr:'+gradient_color.first+';';
					$css+=  $name+'-bg-img:none;';
					$css+=  $name+'-bg-clip:none ;';
					$css+=$name+'-txt-fl:none ;';
				}
			}
		}else{
			$css+= $name+'-cr:'+gradient_color+';';
		}
	} 
  	return vb_isset($css);
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Border Block
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_border_block($name='',$data='',$id='') {

	var $css="";
	if(vb_isset($data[$id])){
		var $border =$data[$id];
		
		
		if(vb_isset($border.width)){
			var $width =$border.width;
			var $block_start= vb_isset($width['block_start']);
			var $block_end= vb_isset($width['block_end']);

			var $inline_start=vb_isset($width['inline_start']);
 			var $inline_end= vb_isset($width['inline_end']);
 
 			if(
			 	vb_is_numeric($block_start) ||
 			 	vb_is_numeric($block_end) || 
				vb_is_numeric($inline_start) || 
			 	vb_is_numeric($inline_end)
   			){
				var $unit = vb_isset($width['unit']) ?$width['unit'] : 'px';
 
 				$css+= vb_is_numeric($block_start) ? $name+'-br-bl-st-wt:'+$block_start+$unit+';' : '';
 				$css+= vb_is_numeric($block_end) ? $name+'-br-bl-en-wt:'+$block_end+$unit+';' : '';
				$css+= vb_is_numeric($inline_start) ? $name+'-br-in-st-wt:'+$inline_start+$unit+';' : '';
				$css+= vb_is_numeric($inline_end) ? $name+'-br-in-en-wt:'+$inline_end+$unit+';' : '';
    			$css+=vb_isset($border['style']) ?  $name+'-br-st:'+$border['style']+';' : '';	
 				$css+=vb_isset($border['color']) ?  $name+'-br-cr:'+$border['color']+';' : '';	
  			} 
		}
	}
	return vb_isset($css);
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Item
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_border($name='',$data='',$id='') {

	var $css="";
	if(vb_isset($data[$id])){
		var $border =$data[$id];
		if(vb_isset($border.width)){
			var $width =$border.width;		
			var $top= vb_isset($width['block_start']);
			var $left=vb_isset($width['inline_start']);
			var $bottom= vb_isset($width['block_end']);
			var $right= vb_isset($width['inline_end']);
 
 			if(
				 vb_is_numeric($top) ||
				vb_is_numeric($left) || 
				 vb_is_numeric($bottom) || 
				 vb_is_numeric($right)
	 
	
			){
 
				var $unit = vb_isset($width['unit']) ?$width['unit'] : 'px';
				$top =  vb_is_numeric($top) ? $top+$unit+'' : '0px';
				$left =  vb_is_numeric($left) ? $left+$unit+'' : '0px';
				$bottom =  vb_is_numeric($bottom) ? $bottom+$unit+'' : '0px';
				$right =   vb_is_numeric($right) ? $right+$unit+'' : '0px';
 				$css+= $name+'-br-wt:'+$top+' '+$right+' '+$bottom+' '+$left+';';
				 
				$css+=vb_isset($border['style']) ?  $name+'-br-st:'+$border['style']+';' : $name+'-br-st: solid;';		
				$css+=vb_isset($border['color']) ?  $name+'-br-cr:'+$border['color']+';' : '';	
				
			}
		} 
	}
	return vb_isset($css);
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Item
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_between_border($name='',$data='',$id='') {
	
	var $css="";
	if(vb_isset($data[$id])){
		var $border =$data[$id];
		if(vb_isset($border.width)){
			var $width =$border.width;		

			if(vb_is_numeric($width)){
 				$css+= $name+'-br-wt:'+$width+'px;';
 				 
					if($width>0){
						$css+= $name+'-gap:2;';
						$css+=$name+'-ofw:hidden;';
						$css+=$name+'-display:inline-block;';
					}else{
						$css+= $name+'-ofw:visible;';
						$css+=$name+'-display:none;';
						$css+= $name+'-gap:1;';
					}
				
				
 				$css+=vb_isset($border['style']) ?  $name+'-br-st:'+$border['style']+';' : $name+'-br-st: solid;';		
				$css+=vb_isset($border['color']) ?  $name+'-br-cr:'+$border['color']+';' : '';	
			}
 		} 
	}
	return vb_isset($css);	
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Item
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_border_mini($name='',$data='',$id='') {
	
	var $css="";
	if(vb_isset($data[$id])){
		var $border =$data[$id];
		if(vb_isset($border.width)){
			var $width =$border.width;		

			if(vb_is_numeric($width)){
				$css+= $name+'-br-wt:'+$width+'px;';
				$css+=vb_isset($border['style']) ?  $name+'-br-st:'+$border['style']+';' : $name+'-br-st: solid;';		
				$css+=vb_isset($border['color']) ?  $name+'-br-cr:'+$border['color']+';' : '';	
			}
			 
		} 
	}
	return vb_isset($css);	
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Item
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_box_shadow($name='', $data='',$id='',$inset='') {
	var $css="";
	if(vb_isset($data[$id])){
		var $shadow =$data[$id];
		var $horizontal= vb_isset($shadow['horizontal']);
		var $vertical=vb_isset($shadow['vertical']);
		var $blur= vb_isset($shadow['blur']);
		var $spread= vb_isset($shadow['spread']); 
		if(
			vb_is_numeric($horizontal) || 
			vb_is_numeric($vertical) || 
			vb_is_numeric($blur) || 
			vb_is_numeric($spread)
		){
			var $unit =  'px';
			$horizontal =vb_is_numeric($horizontal) ?  $horizontal+$unit: '0px';
			$vertical = vb_is_numeric($vertical) ?  $vertical+$unit : '0px';
			$blur = vb_is_numeric($blur)  ?  $blur+$unit: '0px';
			$spread = vb_is_numeric($spread) ?  $spread+$unit: '0px';	
  			$color = vb_isset($shadow['color']);	
 			$position =vb_isset($shadow['position']) ||vb_isset($inset) ? 'inset' : '';
			$position_inset =vb_isset($position) ? '-inset' : '';
			$css+= $name+'-sd:'+$horizontal+' '+$vertical+' '+$blur+' '+$spread+' '+$color+' '+$position+';';
		}
	}
	return vb_isset($css);	
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Unit
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_background( $name='',$data='',$id='',$responsive='' ) {
 
	var $css=""; 
  	if(vb_isset($data[$id])){
		var	$background = $data[$id];
		var $type= vb_isset($background.type);
		if(vb_isset($responsive) ===''){ 
			$css+= vb_var($name+'-cr',$background,'color');

			if(vb_isset($type)){
				var $image='';
				if($type==='gradient'){
					$image=vb_var_gradient($background,'gradient');
 				}else if($type==='image'){
					$image=vb_var_image($background,'image');
					$css+= vb_var($name+'-rp',$background,'repeat');
					$css+= vb_var($name+'-at',$background,'attachment');							
					
				}
 				if(vb_isset($image)){
					$css+= $name+'-img:'+$image+';';
 				} 
				
			}
   		 }
		if(vb_isset($type)){
 			$css+= vb_var($name+'-pos',$background,'position'+$responsive);
 			$css+= vb_var($name+'-sz',$background,'size'+$responsive);
		}
 		 
 	}
 	return vb_isset($css);	
} 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Bacgkround Mini
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_background_mini($data='',$id='',$responsive='' ) {
 
	var $css=""; 
  	if(vb_isset($data[$id])){
		var	$background = $data[$id];
		var $type= vb_isset($background.type);
		if(vb_isset($responsive) ===''){ 
			$css+= vb_var('background-color',$background,'color','important');

			if(vb_isset($type)){
				var $image='';
				if($type==='gradient'){
					$image=vb_var_gradient($background,'gradient');
 				}else if($type==='image'){
					$image=vb_var_image($background,'image');
					$css+= vb_var('background-repeat',$background,'repeat','important');
					$css+= vb_var('background-attachment',$background,'attachment','important');							
					
				}
 				if(vb_isset($image)){
					$css+= 'background-image:'+$image+' !important;';
 				} 
				
			}
   		 }
		if(vb_isset($type)){
 		$css+= vb_var('background-position',$background,'position'+$responsive,'important');
 		$css+= vb_var('background-size',$background,'size'+$responsive,'important');
		}
 		 
 	}
 	return vb_isset($css);	
} 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Item
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_background_color( $name='',$data='',$id='' ) {
 
	var $css=""; 
	var $background= vb_empty($data,$id);
	if(typeof $background === 'object') {
	
		if(vb_isset($data[$id])){
			var $color =vb_isset( $data[$id].first);
			$gradient= vb_var_gradient($data,$id);
			if(vb_isset($gradient)){
				  $color= $gradient;
			}
			if(vb_isset($color)){
				$css+= $name+'-bg:'+$color+';';
			}
		}
 	}else{
		if(vb_empty($background)){
			$css+= $name+'-bg:'+$background+';';
		}		
	}
 	return vb_isset($css);	
} 

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Item
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_border_radius($name='', $data='',$id='') {
	 
	 
	var $css ='';
	if(vb_isset($data[$id])){
		var $redius=$data[$id];
		
		var $top_left= vb_isset($redius['top_left']);
		var $top_right=vb_isset($redius['top_right']);
		var $bottom_right= vb_isset($redius['bottom_right']);
		var $bottom_left= vb_isset($redius['bottom_left']); 
		if(
			vb_is_numeric($top_left) || 
			vb_is_numeric($top_right) || 
			vb_is_numeric($bottom_right) || 
			vb_is_numeric($bottom_left)
		){ 
			var $unit = vb_isset($redius['unit']) ?$redius['unit'] : 'px';
			$top_left = vb_is_numeric($top_left) ? $top_left+$unit: '0px';
			$top_right = vb_is_numeric($top_right) ? $top_right+$unit : '0px';
			$bottom_right = vb_is_numeric($bottom_right) ? $bottom_right+$unit : '0px';
			$bottom_left = vb_is_numeric($bottom_left) ? $bottom_left+$unit : '0px';	
 			$css+= $name+'-rd:'+$top_left+' '+$top_right+' '+$bottom_right+' '+$bottom_left+';';
 		}
	}

	return $css;
 }
 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Padding Block
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 function vb_var_padding_block($name='',$data='',$id='') {

	var $css="";
	if(vb_isset($data[$id])){
		var $padding =$data[$id];
 		var $block_start= vb_isset($padding['block_start']);
		var $inline_start=vb_isset($padding['inline_start']);
		var $block_end= vb_isset($padding['block_end']);
		var $inline_end= vb_isset($padding['inline_end']);
 
		
		if(
			 vb_is_numeric($block_start) ||
			vb_is_numeric($inline_start) || 
			 vb_is_numeric($block_end) || 
			 vb_is_numeric($inline_end)
 

			){
 
			var $unit = vb_isset($padding['unit']) ?$padding['unit'] : 'px';
	 		$css+= vb_is_numeric($block_start) ? $name+'-bl-st:'+$block_start+$unit+';' :  $name+'-bl-st:0px;';
 			$css+= vb_is_numeric($inline_start) ? $name+'-in-st:'+$inline_start+$unit+';' : $name+'-in-st:0px;';
 			$css+= vb_is_numeric($block_end) ? $name+'-bl-en:'+$block_end+$unit+';' : $name+'-bl-en:0px;';
 			$css+= vb_is_numeric($inline_end) ? $name+'-in-en:'+$inline_end+$unit+';' :  $name+'-in-en:0px;';
		 
				 
		} 
	}
	return vb_isset($css);
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Padding
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_padding($name='',$data='',$id='') {
 	var $css="";
	if(vb_isset($data[$id])){
		var $padding =$data[$id];
   		var $size= vb_isset($padding,'size');
   		var $top= vb_isset($padding,'block_start');
		var $left=vb_isset($padding,'inline_start');
		var $bottom= vb_isset($padding,'block_end');
		var $right= vb_isset($padding,'inline_end');
 
		if(vb_isset($size) &&  vb_is_numeric($size)){
			var $unit = vb_isset($padding['unit']) ?$padding['unit'] : 'px';
			$size =   vb_is_numeric($size) ? $size+$unit+'' : '0px';
 			$css+= $name+':'+$size+';';
		}else if(
			vb_is_numeric($top) ||
			vb_is_numeric($left) || 
			vb_is_numeric($bottom) || 
			vb_is_numeric($right)
  		){
			var $unit = vb_isset($padding['unit']) ?$padding['unit'] : 'px';
			$top =  vb_is_numeric($top) ? $top+$unit+'' : '0px';
 			$left =  vb_is_numeric($left) ? $left+$unit+'' : '0px';
			$bottom =  vb_is_numeric($bottom) ? $bottom+$unit+'' : '0px';
			$right =   vb_is_numeric($right) ? $right+$unit+'' : '0px';
 			$css+= $name+':'+$top+' '+$right+' '+$bottom+' '+$left+';';
		  
		} 
		
		
	}
	
	return vb_isset($css);
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Gap
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 function vb_var_gap($name='',$data='',$id='') {

	var $css="";
	if(vb_isset($data[$id])){
		var $gap =$data[$id];
 		var $column= vb_isset($gap['column']);
		var $row=vb_isset($gap['row']);
  
		
		if(
			 vb_is_numeric($column) ||
			vb_is_numeric($row) 
 
		){
 
			var $unit = 'px';
	 		$css+= vb_is_numeric($column) ? $name+'-col-gap:'+$column+$unit+';' :  $name+'-col-gap:0px;';
 			$css+= vb_is_numeric($row) ? $name+'-row-gap:'+$row+$unit+';' :  $name+'-row-gap:0px;';
		} 
	}
	return vb_isset($css);
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Between
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 function vb_var_between( $data='',$responsive=''  ) {
	var $css=""; 
	var $between= vb_isset($data['between'+$responsive]);
   	if(vb_is_numeric($between)){
		$between = parseFloat($between);
		$css+='--vb-gap:'+$between+'px;';

		if($between>=20){
 			$css+='--vb-min-gap:20px;';
 		}else{
 			$css+='--vb-min-gap:'+($between - 20)+'px;';
		}
 	}
	return vb_isset($css);
} 
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		 Title Aglin
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
 function vb_var_title_align( $name='',$data='',$id=''   ) {
	var $css=""; 
	var $algin= vb_isset($data,$id);
   	if($algin=='start'){
		$css+=$name+'-start:none;';
		$css+=$name+'-center:none;';
		$css+=$name+'-end:inline-block;';
 	}else if($algin=='center'){
		$css+=$name+'-start:inline-block;';
		$css+=$name+'-center:none;';
		$css+=$name+'-end:inline-block;';
 	}else if($algin=='end'){
		$css+=$name+'-start:inline-block;';
		$css+=$name+'-center:none;';
		$css+=$name+'-end:none;';
	} else if($algin=='space-between'){
		$css+=$name+'-start:none;';
		$css+=$name+'-center:inline-block;';
		$css+=$name+'-end:none;';
 	}
	 
	return vb_isset($css);
} 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Flex direction
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 function vb_var_flex_direction( $name='',$data='',$id='',$responsive  ) {
	$css=""; 
	var $direction= vb_isset($data,$id+'_flex_direction'+$responsive );
	var $align= vb_isset($data,$id+'_align'+$responsive,'start');
	if($direction=='row'){
		$css+=$name+'-flex-dir:row;';
  		$css+=$name+'-ju-cn:'+$align+';';
 		$css+=$name+'-ag-cn:center;';
  	}else if($direction=='column'){ 
		$css+=$name+'-flex-dir:column;';
  		$css+=$name+'-ag-cn:'+$align+';';
 		$css+=$name+'-ju-cn:center;';
 	} 
	 
	return vb_isset($css);
} 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Animation
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_animation($name='',$data='',$id='') {
	
 	var $css="";
	if(vb_isset($data[$id])){
		var $animation=$data[$id];
 		switch ($animation) {
			case 'none':
				$css+=$name+'-op:1;'+$name+'-tf:none;';
			break;
			case 'fade':
				$css+=$name+'-op:0;'+$name+'-tf:none;';
			break;
			
			case 'fade-up':
			    $css+=$name+'-op:0;'+$name+'-tf:translate3d(0,-100px,0);';
			break;
			case 'fade-down':
			    $css+=$name+'-op:0;'+$name+'-tf:translate3d(0,100px,0);';
			break;
 
			case 'fade-left':
			    $css+=$name+'-op:0;'+$name+'-tf:translate3d(-100px,0,0);';
			break;
			case 'fade-right':
			    $css+=$name+'-op:0;'+$name+'-tf:translate3d(100px,0,0);';
			break;
			case 'flip-up':
			    $css+=$name+'-op:1;'+$name+'-tf:  rotateX(-100deg);';
			break;
			case 'flip-down':
			    $css+=$name+'-op:1;'+$name+'-tf: rotateX(100deg);';
			break;
			
			case 'flip-left':
			    $css+=$name+'-op:1;'+$name+'-tf: rotateY(-100deg);';
			break;
			case 'flip-right':
			    $css+=$name+'-op:1;'+$name+'-tf:rotateY(100deg);';
			break;
 
			case 'slide-up':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(0,-100%,0);';
			break;
			case 'slide-down':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(0,100%,0);;';
			break;
 
			 
			case 'slide-left':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(-100%,0,0);';
			break;
			case 'slide-right':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(100%,0,0);';
			break;
 
 
 
			case 'zoom-in':
			    $css+=$name+'-op:1;'+$name+'-tf: scale(.6);';
			break;
			case 'zoom-in-up':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(0,-100px,0) scale(.6);';
			break;
			case 'zoom-in-down':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(0,100px,0) scale(.6);';
			break;
			case 'zoom-in-left':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(-100px,0,0) scale(.6);';
			break;
			case 'zoom-in-right':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(100px,0,0) scale(.6);';
			break;
 
			case 'zoom-out':
			    $css+=$name+'-op:1;'+$name+'-tf:scale(1.2);';
			break;
			case 'zoom-out-up':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(0,-100px,0) scale(1.2);';
			break;
			case 'zoom-out-down':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(0,100px,0) scale(1.2);';
			break;
			case 'zoom-out-left':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(-100px,0,0) scale(1.2);';
			break;
			case 'zoom-out-right':
			    $css+=$name+'-op:1;'+$name+'-tf:translate3d(100px,0,0) scale(1.2);';
			break;
 
		}
		
 	}
 
	return vb_isset($css);
 }
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Text Stroke
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_var_text_stroke($name='',$data='',$id='') {
	var $css="";
	if(vb_isset($data[$id])){
		var $stroke =$data[$id];
		
		var $size= vb_isset($stroke['size']);
  		if(
			vb_is_numeric($size) 
 		){
			var $unit =   'px';
			$size =vb_is_numeric($size) ?  $size+$unit: '0px';
  			$color = vb_isset($stroke['color']);	
 			$css+= $name+'-txt-st:'+$size+' '+$color+' ;';
			
		}
	}
	return vb_isset($css);	
		
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Text Shadow
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
  function vb_var_text_shadow($name='',$data='',$id='') {
	var $css="";
	if(vb_isset($data[$id])){
		var $shadow =$data[$id];
		
		var $horizontal= vb_isset($shadow['horizontal']);
		var $vertical=vb_isset($shadow['vertical']);
		var $blur= vb_isset($shadow['blur']);
 		if(
			vb_is_numeric($horizontal) || 
			vb_is_numeric($vertical) || 
			vb_is_numeric($blur)  
 		){
			var $unit =   'px';
			$horizontal =vb_is_numeric($horizontal) ?  $horizontal+$unit: '0px';
			$vertical = vb_is_numeric($vertical) ?  $vertical+$unit : '0px';
			$blur = vb_is_numeric($blur)  ?  $blur+$unit: '0px';
 			$color = vb_isset($shadow['color']);	
 			$css+= $name+'-txt-sd:'+$horizontal+' '+$vertical+' '+$blur+' '+$color+';';
 		}
	}
	return vb_isset($css);	
		
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Style FontFamily
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_style_fontfamily($object_style={}, $data={},$id, $id_2) {
 	var $style =Object.assign({}, $object_style);
    var $data_id = vb_isset($data[$id]);
    var $font_family;

    if (typeof $data_id === 'object') {
        $font_family = vb_isset($data_id[$id_2]);
    } else {
        $font_family = $data_id;
    }

    if (vb_isset($font_family)) {
		$font_family = $font_family.replace(/ /g,'+');
        $style['google-font-' + $font_family ] = 'https://fonts.googleapis.com/css?family=' + $font_family + '&display=swap';
    }
	return vb_isset($style);

 }
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Icon FontFamily
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function vb_icon_fontfamily($style ={},$data='',$id='') {
  
	if(vb_isset($data[$id])){
  	  var $font_family = vb_isset($data[$id]);
		if ($font_family.indexOf('fa-') !== -1) {  
 			$style['vb_fontawesome'] = visualbuilder_dir.dir+'assets/css/fonts/fontawesome.css';
		
 		}
		if ($font_family.indexOf('flaticonarrow-') !== -1) {  
 			$style['vb_flaticonarrow'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonarrow.css';
  		}
		if ($font_family.indexOf('flaticonmultimedia-') !== -1) {  
  			$style['vb_flaticonmultimedia'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonarrow.css';
		} 
		
		if ($font_family.indexOf('flaticonbusiness-') !== -1) {  
 			$style['vb_flaticonbusiness'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonbusiness.css';
		} 
		if ($font_family.indexOf('flaticonoffice-') !== -1) {  
 			$style['vb_flaticonoffice'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonoffice.css';
		} 
		if ($font_family.indexOf('flaticoninterface-') !== -1) {  
 			$style['vb_flaticoninterface'] = visualbuilder_dir.dir+'assets/css/fonts/flaticoninterface.css';
		} 
		if ($font_family.indexOf('flaticonessentialset-') !== -1) {  
 			$style['vb_flaticonessentialset'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonessentialset.css';
		} 
		if ($font_family.indexOf('flaticontechsupport-') !== -1) {  
 			$style['vb_flaticontechsupport'] = visualbuilder_dir.dir+'assets/css/fonts/flaticontechsupport.css';
		} 
		if ($font_family.indexOf('flaticontech-') !== -1) {  
 			$style['vb_flaticontech'] = visualbuilder_dir.dir+'assets/css/fonts/flaticontech.css';
		} 
		if ($font_family.indexOf('flaticonstrategy-') !== -1) {  
 			$style['vb_flaticonstrategy'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonstrategy.css';
		} 
		if ($font_family.indexOf('flaticonhipster-') !== -1) {  
			$style['vb_flaticonhipster'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonhipster.css';
		} 
		if ($font_family.indexOf('flaticonfashion-') !== -1) {  
			$style['vb_flaticonfashion'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonfashion.css';
		} 
		if ($font_family.indexOf('flaticonwebdesign-') !== -1) {  
 			$style['vb_flaticonwebdesign'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonwebdesign.css';
		} 
		if ($font_family.indexOf('flaticontravel-') !== -1) {  
 			$style['vb_flaticontravel'] = visualbuilder_dir.dir+'assets/css/fonts/flaticontravel.css';
		} 
 		if ($font_family.indexOf('flaticonnetwork-') !== -1) {  
			$style['vb_flaticonnetwork'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonnetwork.css';
		} 
 		 
  		if ($font_family.indexOf('metrizeicon-') !== -1) {  
			$style['vb_metrizeicon'] = visualbuilder_dir.dir+'assets/css/fonts/metrizeicon.css';
		}
   		if ($font_family.indexOf('typcn-') !== -1) {  
			$style['vb_typcn'] = visualbuilder_dir.dir+'assets/css/fonts/typcn.css';
		} 
	}
	return vb_isset($style);
	
  
}