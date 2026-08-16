param([string]$BaseUrl='http://localhost/Project/Final')
$ErrorActionPreference='Stop'
$results=[System.Collections.Generic.List[object]]::new()
function Add-Result([string]$Name,[bool]$Passed,[string]$Detail){$results.Add([pscustomobject]@{Test=$Name;Passed=$Passed;Detail=$Detail});if(-not$Passed){throw "$Name failed: $Detail"}}
function Get-Status([string]$Url,[string]$Method='GET',$Session=$null,[hashtable]$Body=$null){try{$args=@{Uri=$Url;Method=$Method;UseBasicParsing=$true;TimeoutSec=10};if($Session){$args.WebSession=$Session};if($Body){$args.Body=$Body};$response=Invoke-WebRequest @args;return [pscustomobject]@{Status=[int]$response.StatusCode;Body=$response.Content;Response=$response}}catch{if($_.Exception.Response){$stream=$_.Exception.Response.GetResponseStream();$reader=New-Object IO.StreamReader($stream);return [pscustomobject]@{Status=[int]$_.Exception.Response.StatusCode;Body=$reader.ReadToEnd();Response=$_.Exception.Response}};throw}}
function Login([string]$Email){
    $pageResponse=Invoke-WebRequest -Uri "$BaseUrl/login" -UseBasicParsing -SessionVariable session -TimeoutSec 10
    $match=[regex]::Match($pageResponse.Content,'name="_token" value="([a-f0-9]{64})"')
    if(-not$match.Success){throw 'Login CSRF token missing'}
    $response=Get-Status "$BaseUrl/login" 'POST' $session @{_token=$match.Groups[1].Value;email=$Email;password='123456'}
    $expectedPath=if($Email-eq'admin@gmail.com'){'/admin/dashboard'}elseif($Email-eq'author1@gmail.com'){'/author/dashboard'}else{'/editor/dashboard'}
    $finalPath=$response.Response.BaseResponse.ResponseUri.AbsolutePath
    if($response.Status-ne200-or$finalPath-notlike"*$expectedPath"){throw "Login $Email failed: HTTP $($response.Status), final path '$finalPath'"}
    return $session
}

foreach($case in @(@('Health','/health',200),@('Homepage','/',200),@('Category','/category/cong-nghe',200),@('Published post','/post/mvc-la-gi-trong-lap-trinh-php',200),@('Search page','/search?q=PHP',200),@('Quick search API','/api/posts/search?q=PHP',200),@('Draft hidden','/post/huong-dan-su-dung-pdo-trong-php',404),@('Unknown route','/not-a-real-route',404))){$r=Get-Status ($BaseUrl+$case[1]);Add-Result $case[0] ($r.Status-eq$case[2]) "HTTP $($r.Status)"}
$wrongMethod=Get-Status "$BaseUrl/health" 'POST';Add-Result 'Method conflict' ($wrongMethod.Status-eq405) "HTTP $($wrongMethod.Status)"

$admin=Login 'admin@gmail.com';foreach($path in @('/admin/dashboard','/admin/users','/admin/categories','/admin/tags','/admin/posts','/admin/comments','/editor/posts/pending')){$r=Get-Status ($BaseUrl+$path) 'GET' $admin;Add-Result "Admin $path" ($r.Status-eq200) "HTTP $($r.Status)"}
$adminComments=Get-Status "$BaseUrl/admin/comments" 'GET' $admin;Add-Result 'Admin comment XSS encoded' ($adminComments.Body-match '&lt;script&gt;alert\(&quot;XSS&quot;\)&lt;/script&gt;') 'Encoded payload in HTML'

$author=Login 'author1@gmail.com';foreach($path in @('/author/dashboard','/author/posts','/author/posts/create')){$r=Get-Status ($BaseUrl+$path) 'GET' $author;Add-Result "Author $path" ($r.Status-eq200) "HTTP $($r.Status)"};foreach($path in @('/admin/dashboard','/editor/dashboard')){$r=Get-Status ($BaseUrl+$path) 'GET' $author;Add-Result "Author denied $path" ($r.Status-eq403) "HTTP $($r.Status)"}
$badCsrf=Get-Status "$BaseUrl/author/posts/11/delete" 'POST' $author @{_token='invalid'};Add-Result 'Invalid CSRF no mutation' ($badCsrf.Status-eq419) "HTTP $($badCsrf.Status)"

$editor=Login 'editor@gmail.com';foreach($path in @('/editor/dashboard','/editor/posts/pending')){$r=Get-Status ($BaseUrl+$path) 'GET' $editor;Add-Result "Editor $path" ($r.Status-eq200) "HTTP $($r.Status)"};$denied=Get-Status "$BaseUrl/admin/dashboard" 'GET' $editor;Add-Result 'Editor denied admin' ($denied.Status-eq403) "HTTP $($denied.Status)"

$results|Format-Table -AutoSize
"HTTP integration smoke tests passed: $($results.Count) checks."
