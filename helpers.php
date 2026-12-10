<?php

/* GET THE BASE PATH    
* @param string $path
* @return string
*/

function basePath($path = '')
{
    return __DIR__ . '/' . $path;
}


/* LOAD A VIEW
*@params string $name
*@return void
*/

function loadView($name, $data = [])
{
    $viewPath = basePath("App/views/{$name}.view.php");

    if (file_exists($viewPath)) {
        extract($data);
        require $viewPath;
    } else {
        echo "View '{$name}' not found!";
    }
}

/* LOAD A PARTIAL
*@params string $name
*@return void
*/

function loadPartial($name)
{
    $partialPath = basePath("App/views/partials/{$name}.php");

    if (file_exists($partialPath)) {
        require $partialPath;
    } else {
        echo "View '{$name}' not found!";
    }
}





/* INSPECT A VALUE(S)
*@params mixed $value
*@return void
*/

function inspect($value)
{
    echo '<pre>';
    var_dump($value);
    echo '</pre>';
}


/* INSPECT A VALUE(S) AND DIEEEEEE
*@params mixed $value
*@return void
*/

function inspectAndDie($value)
{
    echo '<pre>';
    var_dump($value);
    echo '</pre>';
    die();
}

// function inspectAndDie($value){
//     echo '<pre>';
//     die(var_dump($value););
//     echo '</pre>';
    
// }

/**
 * FORMAT SALARY
 * @param string $salary
 * @return string formatted salary
 */

function formatSalary($salary)
{
    return '$' . number_format((float) $salary);
}
