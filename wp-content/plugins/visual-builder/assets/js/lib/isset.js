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
