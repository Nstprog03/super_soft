<?php $moods = Config::get('constants.moods');
$style = '';
if((isset($staff_data) && !empty($staff_data) && isset($moods[$staff_data->mood_type])) && $staff_data->mood_type == 'happy'){
    $style = 'background-color:transparent!important;';
}
?>
<!-- <header class='d-flex align-items-center @if(Auth::user()->type != 13 && Auth::user()->type != 14) justify-content-between @else justify-content-end @endif flex-grow-1 header px-3 px-xl-0' style="{{$style}}"> -->
<header class='d-flex align-items-center @if(Auth::user()->type != 13 && Auth::user()->type != 14) justify-content-between @else justify-content-end @endif flex-grow-1 header px-3 px-xl-0' style="">
    <button type="button" class="btn px-0 aside-menu-container__aside-menubar d-block d-xl-none sidebar-btn">
        <i class="fa-solid fa-bars fs-1"></i>
    </button>
    @if(Auth::user()->type != 13 && Auth::user()->type != 14)
        <!-- <nav class="navbar navbar-expand-xl navbar-light {{(Auth()->user()->dark_mode) ? 'bg-light' : 'bg-white' }} top-navbar d-xl-flex d-block px-3 px-xl-0 py-4 py-xl-0 "id="nav-header" style="{{$style}}width: 76%; text-align: center;float: left;    height: 150px;"> -->
        <nav class="navbar navbar-expand-xl navbar-light {{(Auth()->user()->dark_mode) ? 'bg-light' : 'bg-white' }} top-navbar d-xl-flex d-block px-3 px-xl-0 py-4 py-xl-0 "id="nav-header" style="width: 76%; text-align: center;float: left;    height: 150px;">
            <div class="container-fluid" style="padding: 0px !important;">
                <div class="navbar-collapse" style="float: none;display: inline-block !important;width: auto;">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 topmenu" style="display: inline-block !important;">
                        <li class="nav-item active">
                            <a class="nav-link d-flex align-items-center" aria-current="page" href="{{url('/')}}/admin/dashboard" style="background:#0076D6 !important; ">
                                <span class="aside-menu-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#515acc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                </span>
                                <span class="aside-menu-title" style="background:#0076D6 !important;">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#taskDropdown" aria-expanded="false" style="color:#0076D6 !important;background:#EEE !important;">
                                <span class="aside-menu-icon">
                                    <svg width="22" height="20" viewBox="0 0 18 18" xmlns="http://www.w3.org/2000/svg" class="f-shrink-0 icon"><path fill="currentcolor" d="M0.0828857 9.00006C0.0828857 4.39053 3.94646 0.640381 8.69541 0.640381C10.4682 0.640381 12.1138 1.16881 13.4852 2.06457C13.6165 2.15029 13.631 2.33502 13.5185 2.44419L12.6448 3.29222C12.5613 3.37331 12.4331 3.38558 12.3335 3.32521C11.2765 2.6842 10.0302 2.31232 8.69541 2.31232C4.89643 2.31232 1.80539 5.31261 1.80539 9.00006C1.80539 12.6875 4.89643 15.6878 8.69541 15.6878C12.4944 15.6878 15.5854 12.6875 15.5854 9.00006C15.5854 8.59033 15.5473 8.18889 15.4743 7.79953C15.4585 7.71527 15.4848 7.62827 15.5463 7.56856L16.5616 6.58307C16.6925 6.45599 16.9106 6.50765 16.9631 6.68237C17.1846 7.41884 17.3079 8.19533 17.3079 9.00006C17.3079 13.6096 13.4444 17.3597 8.69541 17.3597C3.94646 17.3597 0.0828857 13.6096 0.0828857 9.00006ZM7.83412 10.3264L16.3507 2.05981C16.5447 1.87151 16.8532 1.87151 17.0472 2.05981L17.5472 2.54511C17.7495 2.74151 17.7495 3.06628 17.5472 3.26267L8.18237 12.3526C7.98838 12.5409 7.67986 12.5409 7.48588 12.3526L4.14981 9.11445C3.94748 8.91805 3.94748 8.59328 4.14981 8.39689L4.6498 7.91158C4.84379 7.72329 5.15231 7.72329 5.34629 7.91158L7.83412 10.3264Z"></path></svg>
                                </span>
                                <span class="aside-menu-title">My Tasks</span>
                            </a>
                            <ul class="submenu collapse" id="taskDropdown" style="">
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('task.mytasklist') }}">
                                       <span class="aside-menu-title">- My Tasks</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{url('/')}}/admin/sampleList">
                                        <span class="aside-menu-title">- QA Reviews</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a style="color:#0076D6 !important;background:#EEE !important;" class="nav-link d-flex align-items-center collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#donornewDropdown" aria-expanded="false">
                                <span class="aside-menu-icon">
                                    <svg class="svg-inline--fa fa-circle-dollar-to-slot" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle-dollar-to-slot" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="" style="height: 21px;"><path fill="currentColor" d="M326.7 403.7C304.7 411.6 280.8 416 256 416C231.2 416 207.3 411.6 185.3 403.7C184.1 403.6 184.7 403.5 184.5 403.4C154.4 392.4 127.6 374.6 105.9 352C70.04 314.6 48 263.9 48 208C48 93.12 141.1 0 256 0C370.9 0 464 93.12 464 208C464 263.9 441.1 314.6 406.1 352C405.1 353 404.1 354.1 403.1 355.1C381.7 376.4 355.7 393.2 326.7 403.7L326.7 403.7zM235.9 111.1V118C230.3 119.2 224.1 120.9 220 123.1C205.1 129.9 192.1 142.5 188.9 160.8C187.1 171 188.1 180.9 192.3 189.8C196.5 198.6 203 204.8 209.6 209.3C221.2 217.2 236.5 221.8 248.2 225.3L250.4 225.9C264.4 230.2 273.8 233.3 279.7 237.6C282.2 239.4 283.1 240.8 283.4 241.7C283.8 242.5 284.4 244.3 283.7 248.3C283.1 251.8 281.2 254.8 275.7 257.1C269.6 259.7 259.7 261 246.9 259C240.9 258 230.2 254.4 220.7 251.2C218.5 250.4 216.3 249.7 214.3 249C203.8 245.5 192.5 251.2 189 261.7C185.5 272.2 191.2 283.5 201.7 286.1C202.9 287.4 204.4 287.9 206.1 288.5C213.1 291.2 226.4 295.4 235.9 297.6V304C235.9 315.1 244.9 324.1 255.1 324.1C267.1 324.1 276.1 315.1 276.1 304V298.5C281.4 297.5 286.6 295.1 291.4 293.9C307.2 287.2 319.8 274.2 323.1 255.2C324.9 244.8 324.1 234.8 320.1 225.7C316.2 216.7 309.9 210.1 303.2 205.3C291.1 196.4 274.9 191.6 262.8 187.9L261.1 187.7C247.8 183.4 238.2 180.4 232.1 176.2C229.5 174.4 228.7 173.2 228.5 172.7C228.3 172.3 227.7 171.1 228.3 167.7C228.7 165.7 230.2 162.4 236.5 159.6C242.1 156.7 252.9 155.1 265.1 156.1C269.5 157.7 283 160.3 286.9 161.3C297.5 164.2 308.5 157.8 311.3 147.1C314.2 136.5 307.8 125.5 297.1 122.7C292.7 121.5 282.7 119.5 276.1 118.3V112C276.1 100.9 267.1 91.9 256 91.9C244.9 91.9 235.9 100.9 235.9 112V111.1zM48 352H63.98C83.43 377.9 108 399.7 136.2 416H64V448H448V416H375.8C403.1 399.7 428.6 377.9 448 352H464C490.5 352 512 373.5 512 400V464C512 490.5 490.5 512 464 512H48C21.49 512 0 490.5 0 464V400C0 373.5 21.49 352 48 352H48z"></path></svg>
                                </span>
                                <span class="aside-menu-title">Donor</span>
                            </a>
                            <ul class="submenu collapse" id="donornewDropdown" style="">
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{url('/')}}/admin/donor">
                                       <span class="aside-menu-title">- Donor List</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{url('/')}}/admin/sampleList">
                                        <span class="aside-menu-title">- Visitors</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a style="color:#0076D6 !important;background:#EEE !important;" class="nav-link d-flex align-items-center collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#testnewDropdown" aria-expanded="false">
                                <span class="aside-menu-icon">
                                    <svg viewBox="0 0 24 24" fill="currentcolor" xmlns="http://www.w3.org/2000/svg" style="height: 21px;"><g id="SVGRepo_bgCarrier" stroke-width="0" ></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier" > <path d="M9.74872 2.49415L18.1594 7.31987M9.74872 2.49415L2.65093 14.7455C1.31093 17.0584 2.10615 20.0159 4.42709 21.3513C6.74803 22.6867 9.7158 21.8942 11.0558 19.5813L12.5511 17.0003M9.74872 2.49415L8.91283 2M18.1594 7.31987L15.902 11.2163M18.1594 7.31987L19 7.80374M15.902 11.2163L14.1886 14.1738M15.902 11.2163L13.344 9.74451M14.1886 14.1738L12.5511 17.0003M14.1886 14.1738L9.98568 11.7556M12.5511 17.0003L9.93838 15.4971" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path> <path d="M22 14.9166C22 16.0672 21.1046 16.9999 20 16.9999C18.8954 16.9999 18 16.0672 18 14.9166C18 14.1967 18.783 13.2358 19.3691 12.6174C19.7161 12.2512 20.2839 12.2512 20.6309 12.6174C21.217 13.2358 22 14.1967 22 14.9166Z" stroke="currentColor" stroke-width="1.5"></path> </g></svg>
                                </span>
                               <span class="aside-menu-title">Tests</span>
                            </a>
                            <ul class="submenu collapse" id="testnewDropdown" style="">
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{url('/')}}/admin/donor">
                                       <span class="aside-menu-title">- Queues</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{url('/')}}/admin/sampleList">
                                        <span class="aside-menu-title">- Sample</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a style="color:#0076D6 !important;background:#EEE !important;" class="nav-link d-flex align-items-center collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#issuesnewDropdown" aria-expanded="false">
                                <span class="aside-menu-icon">
                                    <svg class="svg-inline--fa fa-triangle-exclamation" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="triangle-exclamation" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="" style="height: 19px;"><path fill="currentColor" d="M506.3 417l-213.3-364c-16.33-28-57.54-28-73.98 0l-213.2 364C-10.59 444.9 9.849 480 42.74 480h426.6C502.1 480 522.6 445 506.3 417zM232 168c0-13.25 10.75-24 24-24S280 154.8 280 168v128c0 13.25-10.75 24-23.1 24S232 309.3 232 296V168zM256 416c-17.36 0-31.44-14.08-31.44-31.44c0-17.36 14.07-31.44 31.44-31.44s31.44 14.08 31.44 31.44C287.4 401.9 273.4 416 256 416z"></path></svg>
                                </span>
                                <span class="aside-menu-title">Issues</span>
                            </a>
                            <ul class="submenu collapse" id="issuesnewDropdown" style="">
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{url('/')}}/admin/donor">
                                       <span class="aside-menu-title">- Collection Exception</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{url('/')}}/admin/sampleList">
                                        <span class="aside-menu-title">- Collection Issues </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a style="color:#0076D6 !important;background:#EEE !important;" class="nav-link d-flex align-items-center" aria-current="page" href="#">
                                <span class="aside-menu-icon">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="height: 21px;"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M9 21H15M9 21V16M9 21H3.6C3.26863 21 3 20.7314 3 20.4V16.6C3 16.2686 3.26863 16 3.6 16H9M15 21V9M15 21H20.4C20.7314 21 21 20.7314 21 20.4V3.6C21 3.26863 20.7314 3 20.4 3H15.6C15.2686 3 15 3.26863 15 3.6V9M15 9H9.6C9.26863 9 9 9.26863 9 9.6V16" stroke="currentcolor" stroke-width="1.5"></path> </g></svg>
                                </span>
                                <span class="aside-menu-title">Reports</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a style="color:#0076D6 !important;background:#EEE !important;" class="nav-link d-flex align-items-center collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#settingnewDropdown" aria-expanded="false">
                                <span class="aside-menu-icon">
                                    <svg class="svg-inline--fa fa-gears" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="gears" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg="" style="    height: 19px;"><path fill="currentColor" d="M286.3 155.1C287.4 161.9 288 168.9 288 175.1C288 183.1 287.4 190.1 286.3 196.9L308.5 216.7C315.5 223 318.4 232.1 314.7 241.7C312.4 246.1 309.9 252.2 307.1 257.2L304 262.6C300.1 267.6 297.7 272.4 294.2 277.1C288.5 284.7 278.5 287.2 269.5 284.2L241.2 274.9C230.5 283.8 218.3 290.9 205 295.9L198.1 324.9C197 334.2 189.8 341.6 180.4 342.8C173.7 343.6 166.9 344 160 344C153.1 344 146.3 343.6 139.6 342.8C130.2 341.6 122.1 334.2 121 324.9L114.1 295.9C101.7 290.9 89.5 283.8 78.75 274.9L50.53 284.2C41.54 287.2 31.52 284.7 25.82 277.1C22.28 272.4 18.98 267.5 15.94 262.5L12.92 257.2C10.13 252.2 7.592 247 5.324 241.7C1.62 232.1 4.458 223 11.52 216.7L33.7 196.9C32.58 190.1 31.1 183.1 31.1 175.1C31.1 168.9 32.58 161.9 33.7 155.1L11.52 135.3C4.458 128.1 1.62 119 5.324 110.3C7.592 104.1 10.13 99.79 12.91 94.76L15.95 89.51C18.98 84.46 22.28 79.58 25.82 74.89C31.52 67.34 41.54 64.83 50.53 67.79L78.75 77.09C89.5 68.25 101.7 61.13 114.1 56.15L121 27.08C122.1 17.8 130.2 10.37 139.6 9.231C146.3 8.418 153.1 8 160 8C166.9 8 173.7 8.418 180.4 9.23C189.8 10.37 197 17.8 198.1 27.08L205 56.15C218.3 61.13 230.5 68.25 241.2 77.09L269.5 67.79C278.5 64.83 288.5 67.34 294.2 74.89C297.7 79.56 300.1 84.42 304 89.44L307.1 94.83C309.9 99.84 312.4 105 314.7 110.3C318.4 119 315.5 128.1 308.5 135.3L286.3 155.1zM160 127.1C133.5 127.1 112 149.5 112 175.1C112 202.5 133.5 223.1 160 223.1C186.5 223.1 208 202.5 208 175.1C208 149.5 186.5 127.1 160 127.1zM484.9 478.3C478.1 479.4 471.1 480 464 480C456.9 480 449.9 479.4 443.1 478.3L423.3 500.5C416.1 507.5 407 510.4 398.3 506.7C393 504.4 387.8 501.9 382.8 499.1L377.4 496C372.4 492.1 367.6 489.7 362.9 486.2C355.3 480.5 352.8 470.5 355.8 461.5L365.1 433.2C356.2 422.5 349.1 410.3 344.1 397L315.1 390.1C305.8 389 298.4 381.8 297.2 372.4C296.4 365.7 296 358.9 296 352C296 345.1 296.4 338.3 297.2 331.6C298.4 322.2 305.8 314.1 315.1 313L344.1 306.1C349.1 293.7 356.2 281.5 365.1 270.8L355.8 242.5C352.8 233.5 355.3 223.5 362.9 217.8C367.6 214.3 372.5 210.1 377.5 207.9L382.8 204.9C387.8 202.1 392.1 199.6 398.3 197.3C407 193.6 416.1 196.5 423.3 203.5L443.1 225.7C449.9 224.6 456.9 224 464 224C471.1 224 478.1 224.6 484.9 225.7L504.7 203.5C511 196.5 520.1 193.6 529.7 197.3C535 199.6 540.2 202.1 545.2 204.9L550.5 207.9C555.5 210.1 560.4 214.3 565.1 217.8C572.7 223.5 575.2 233.5 572.2 242.5L562.9 270.8C571.8 281.5 578.9 293.7 583.9 306.1L612.9 313C622.2 314.1 629.6 322.2 630.8 331.6C631.6 338.3 632 345.1 632 352C632 358.9 631.6 365.7 630.8 372.4C629.6 381.8 622.2 389 612.9 390.1L583.9 397C578.9 410.3 571.8 422.5 562.9 433.2L572.2 461.5C575.2 470.5 572.7 480.5 565.1 486.2C560.4 489.7 555.6 492.1 550.6 496L545.2 499.1C540.2 501.9 534.1 504.4 529.7 506.7C520.1 510.4 511 507.5 504.7 500.5L484.9 478.3zM512 352C512 325.5 490.5 304 464 304C437.5 304 416 325.5 416 352C416 378.5 437.5 400 464 400C490.5 400 512 378.5 512 352z"></path></svg>
                                </span>
                                <span class="aside-menu-title">Settings</span>
                            </a>
                            <ul class="submenu collapse" id="settingnewDropdown" style="">
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('screening.bodyparameters') }}">
                                       <span class="aside-menu-title">- Body Parameters</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('setting.collectionexception') }}">
                                        <span class="aside-menu-title">- Collection Exception</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('setting.collectionissue') }}">
                                       <span class="aside-menu-title">- Collection Issue</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('ethnicity.index') }}">
                                        <span class="aside-menu-title">- {{ __('messages.ethnicities') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('setting.formgrouplist') }}">
                                       <span class="aside-menu-title">- Form Group</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('issue.issuetype') }}">
                                        <span class="aside-menu-title">- Issue Type</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('whitelist-IP.index') }}">
                                       <span class="aside-menu-title">- {{ __('messages.whitelist_ip.whitelist_ip') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('language.index') }}">
                                        <span class="aside-menu-title">- {{ __('messages.languages') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('note.notetype') }}">
                                       <span class="aside-menu-title">- Note Type</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('donor.panelTestinglist') }}">
                                        <span class="aside-menu-title">- Panel Testing</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('qualities.index') }}">
                                       <span class="aside-menu-title">- {{ __('messages.qualities') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('roles.index') }}">
                                        <span class="aside-menu-title">- {{ __('messages.roles') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('equipment.sftp') }}">
                                       <span class="aside-menu-title">- SFTP</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('street.streetList') }}">
                                        <span class="aside-menu-title">- Street</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('staffs.index') }}">
                                       <span class="aside-menu-title">- {{ __('messages.staffs') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('equipment.samplesubmissionformate') }}">
                                        <span class="aside-menu-title">- Sample Submission</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('task.tasklist') }}">
                                       <span class="aside-menu-title">- Task List</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('setting.traininglist') }}">
                                        <span class="aside-menu-title">- Training</span>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('zipcode.zipcodeList') }}">
                                       <span class="aside-menu-title">- Zipcode</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link d-flex align-items-center" aria-current="page" href="#">
                                <span class="aside-menu-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5.5 text-slate-500 dark:text-navy-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="    height: 21px;">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                </svg>
                                </span>
                                <span class="aside-menu-title">All other</span>
                            </a>
                        </li> -->
                    </ul>
                </div>
            </div>
        </nav>
    @endif
    <ul class="nav align-items-center" style="height: 104px;float: right;">
        @if(Auth::user()->type != 14)
            @impersonating
            <li class="px-xxl-3 px-2">
                <span class="text-primary">
                    <a data-turbo="false" data-turbo-eval="false" href="{{ route('impersonate.leave') }}">
                        <i class="fas fa-user-check fs-2"></i>
                    </a>
                </span>
            </li>
            @endImpersonating
            <li class="px-sm-3 px-2">
                @if(Auth::user()->dark_mode)
                    <a href="javascript:void(0)" title="Switch to Light mode"><i
                            class="fa-solid fa-moon text-primary fs-2 apply-dark-mode"></i></a>
                @else
                    <a href="javascript:void(0)" title="Switch to Dark mode"><i
                            class="fa-solid fa-sun text-primary fs-2 apply-dark-mode"></i></a>
                @endif
            </li>
            @php
                $notifications = getNotification();
            @endphp
            @if(getLogInUser()->hasRole('doctor') || getLogInUser()->hasRole('patient'))
            <li class="px-sm-3 px-2" >
                <div class="dropdown custom-dropdown d-flex align-items-center py-4">
                    <button class="btn dropdown-toggle hide-arrow ps-2 pe-0" type="button" id="dropdownMenuButton1"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-bell text-primary fs-2"></i>
                        @if(count($notifications) != 0)
                            <span class="badge bg-primary rounded-circle position-absolute d-flex mt-2 notification-counter" id="header-notification-counter">{{ count($notifications) }}</span>
                        @endif
                    </button>
                    <div class="dropdown-menu py-0 my-2" aria-labelledby="dropdownMenuButton1">
                        <div class="text-start border-bottom py-4 px-7">
                            <h3 class="text-gray-900 mb-0">{{ __('messages.notification.notification') }}</h3>
                        </div>
                        <div class="px-7 mt-5 inner-scroll height-270">
                            @if(count($notifications) > 0)
                                @foreach($notifications as $notification)
                                    <a href="javascript:void(0)" data-id="{{ $notification->id }}"
                                    class="readNotification text-decoration-none"
                                    id="readNotification">
                                        <div class="d-flex position-relative mb-5">
                                            <span class="me-5 text-primary fs-2 icon-label"><i class="{{ getNotificationIcon($notification->type) }}"></i></span>
                                            <div>
                                                <h5 class="text-gray-900 fs-6 mb-2">{{ $notification->title }}</h5>
                                                <h6 class="text-gray-600 fs-small fw-light mb-0">{{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans(null, true)}}</h6>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                                <div class="empty-state fs-6 text-gray-800 fw-bold text-center mt-5 d-none"
                                    data-height="400">
                                    <h5 class="text-gray-900 fs-6 mb-2">{{ __('messages.notification.you_don`t_have_any_new_notification') }}</h5>
                                </div>
                            @else
                                <div class="empty-state fs-6 text-gray-800 fw-bold text-center mt-5"
                                    data-height="400">
                                    <h5 class="text-gray-900 fs-6 mb-2">{{ __('messages.notification.you_don`t_have_any_new_notification') }}</h5>
                                </div>
                            @endif
                        </div>
                        <div class="text-center border-top p-4 {{ count($notifications) > 0 ? '' : 'd-none' }}" id="readAllNotification">
                            <a href="javascript:void(0)" class="text-decoration-none">
                                <h5 class="text-primary mb-0 fs-5">{{ __('messages.notification.mark_all_as_read') }}</h5>
                            </a>
                        </div>
                    </div>
                </div>
            </li>
            @endif
        @endif
            <li class="px-sm-3 px-2" style="padding-left: 0px !important;">
                <div class="dropdown d-flex align-items-center py-4">
                    <!-- <div class="image image-circle image-mini">
                        @if(getLogInUser()->hasRole('patient'))
                            <img class="img-fluid" alt="img-fluid"
                                src="{{ getLogInUser()->patient->profile }}"/>
                        @elseif(getLogInUser()->hasRole('doctor'))
                            <img class="img-fluid" alt="img-fluid"
                                src="{{ getLogInUser()->profile_image }}"/>
                        @else
                            <img class="img-fluid" alt="img-fluid"
                                src="{{ getLogInUser()->profile_image }}"/>
                        @endif
                    </div> -->
                    <button class="btn dropdown-toggle ps-2" type="button" id="menuDropDown"
                            data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside" style="padding-right: 10px !important;background: #0076D6;color: #fff;">
                        {{ getLogInUser()->full_name }}
                    </button>
                    <div class="dropdown-menu py-7 pb-4 my-2" aria-labelledby="menuDropDown">
                        <div class="text-center border-bottom pb-5">
                            <div class="image image-circle image-tiny mb-5">
                                @if(getLogInUser()->hasRole('patient'))
                                    <img class="img-fluid" alt="img-fluid" src="{{url('/')}}/assets/image/avatar-13.png"/>
                                @elseif(getLogInUser()->hasRole('doctor'))
                                    <img class="img-fluid" alt="img-fluid"
                                        src="{{url('/')}}/assets/image/avatar-13.png"/>
                                @else
                                    <img class="img-fluid" alt="img-fluid"
                                        src="{{url('/')}}/assets/image/avatar-13.png"/>
                                @endif
                            </div>
                            <h3 class="text-gray-900">{{ getLogInUser()->full_name }}</h3>
                            <h4 class="mb-0 fw-400 fs-6">{{ getLogInUser()->email }}</h4>
                        </div>
                        <ul class="pt-4">
                            <li>
                                <a class="dropdown-item text-gray-900" href="{{ route('profile.setting') }}">
                                <span class="dropdown-icon me-4 text-gray-600">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                    {{ __('messages.user.account_setting') }}
                                </a>
                            </li>
                            @if(getLogInUser()->hasRole('super_admin'))
                            <li>
                                <a class="dropdown-item text-gray-900" id="openBookingSlotsPopup" href="javascript:;">
                                <span class="dropdown-icon me-4 text-gray-600">
                                    <i class="fa-solid fa-folder-open"></i>
                                </span>
                                    Booking Slots Limit
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-gray-900" id="openDefaultSentencePopup" href="javascript:;">
                                <span class="dropdown-icon me-4 text-gray-600">
                                    <i class="fa-solid fa-question"></i>
                                </span>
                                    SuperAI Default Sentence
                                </a>
                            </li>
                            @endif
                            @if((is_impersonating() === false))
                                <li>
                                    <a class="dropdown-item text-gray-900" id="changePassword" href="javascript:void(0)">
                                        <span class="dropdown-icon me-4 text-gray-600">
                                            <i class="fa-solid fa-lock"></i>
                                        </span>
                                        {{ __('messages.user.change_password') }}
                                    </a>
                                </li>
                            @endif
                            @if(getLogInUser()->hasRole('doctor') || getLogInUser()->hasRole('patient'))
                            <li>
                                <a class="dropdown-item text-gray-900" id="emailNotification" href="javascript:void(0)">
                                        <span class="dropdown-icon me-4 text-gray-600">
                                            <i class="fa-solid fa-bell"></i>
                                        </span>
                                    {{ __('messages.user.email_notification') }}
                                </a>
                            </li>
                            @endif
                            @if(session('impersonated_by'))
                            <li>
                                <a class="dropdown-item text-gray-900" href="{{ route('impersonate.leave') }}"
                                data-turbo="false">
                                        <span class="dropdown-icon me-4 text-gray-600">
                                            <i class="fa-solid fa-user-check"></i>
                                        </span>
                                    {{ __('messages.user.return_to_admin') }}
                                </a>
                            </li>
                            @endif

                            <li>
                                <a class="dropdown-item text-gray-900 d-flex" href="javascript:void(0)">
                                    <span class="dropdown-icon me-4 text-gray-600">
                                        <i class="fa-solid fa-right-from-bracket"></i>
                                    </span>
                                    <form id="logout-form" action="{{ route('logout')}}" method="post">
                                        @csrf
                                    </form>
                                    <span onclick="event.preventDefault(); localStorage.clear();  document.getElementById('logout-form').submit();">
                                        {{ __('messages.user.sign_out') }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </li>
            <li>
                <button type="button" class="btn px-0 d-block d-xl-none header-btn pb-2">
                    <i class="fa-solid fa-bars fs-1"></i>
                </button>
            </li>
    </ul>

    <script>
        $(document).ready(function () {
            $(".nav-link[data-bs-toggle='collapse']").on('click', function () {
                // Hide all other submenus
                $(".submenu.collapse.show").not($(this).siblings(".submenu")).collapse('hide');
            });
        });
    </script>
</header>
<div class="bg-overlay" id="nav-overly"></div>
