<?php

class Flasher {
    public static function setFlash($message, $action, $type) {
        $_SESSION['flash'] = [
            'message' => $message,
            'action' => $action,
            'type' => $type
        ];
    }

    public static function setValidationErrors($errors, $old){
        $_SESSION['validation_errors'] = [
            'errors' => $errors,
            'old' => $old
        ];
    }
    
    public static function getValidationErrors(){
        if(isset($_SESSION['validation_errors'])){
            $data = $_SESSION['validation_errors'];
            unset($_SESSION['validation_errors']);
            return $data;
        }
    }

    public static function toast()
        {
            if( isset($_SESSION['flash']) ) {
                $style = [];
                switch($_SESSION['flash']['type']){
                    case "success":
                        $style = [
                            'bg_color' => 'border-green-500 bg-green-50',
                            'title' => 'text-green-800',
                            'text' => 'text-green-700',
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="-mt-0.5 size-6 text-green-700">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>'
                        ];
                        break;
                    case "error":
                        $style = [
                            'bg_color' => 'border-red-500 bg-red-50',
                            'title' => 'text-red-800',
                            'text' => 'text-red-700',
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="-mt-0.5 size-6 text-red-700">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"></path>
                                        </svg>'
                        ];
                        break;
                    case "danger":
                        $style = [
                            "bg_color" => 'order-amber-500 bg-amber-50',
                            'title' => 'text-amber-800',
                            'text' => 'text-amber-700',
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="-mt-0.5 size-6 text-amber-700">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"></path>
                                        </svg>'
                        ];
                }

                echo '
                    <div id="flash-message" role="alert" class="rounded-md border '.$style['bg_color'].' p-4 shadow-sm fixed top-5 right-5 w-sm">
                        <div class="flex items-start gap-4">
                            '.$style['icon'].'

                            <div class="flex-1">
                            <strong class="block leading-tight font-medium '.$style['title'].'"> '.$_SESSION['flash']['action'].' </strong>

                            <p class="mt-0.5 text-sm '.$style['text'].'">
                                '.$_SESSION['flash']['message'].'
                            </p>
                            </div>
                        </div>
                    </div>
                    ';
                
                unset($_SESSION['flash']);
            }
        }
}