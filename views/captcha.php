<?php
session_start(); // 确保会话已启动
function getCaptcha($width, $height, $lines = 10, $length = 4)
{
    // 创建图像资源
    $img = imagecreatetruecolor($width, $height);

    // 设置背景色（浅色）
    $bg_color = imagecolorallocate($img, mt_rand(200, 255), mt_rand(200, 255), mt_rand(200, 255));
    imagefill($img, 0, 0, $bg_color);

    // 定义验证码字符集（大写字母+小写字母+数字）
    $str_arr = array_merge(range('A', 'Z'), range('a', 'z'), range('0', '9'));
    shuffle($str_arr);

    // 随机生成验证码字符串
    $captcha = '';
    for ($i = 0; $i < $length; $i++)
    {
        $captcha .= $str_arr[mt_rand(0, count($str_arr) - 1)];
    }

    // 将验证码保存到Session中，便于后续验证
    $_SESSION['captcha'] = $captcha;

    // 设置验证码字符颜色
    $str_color = imagecolorallocate($img, mt_rand(0, 80), mt_rand(0, 80), mt_rand(0, 80));

    // 使用 imagestring 来绘制验证码文字，设置字体路径
    imagestring($img, 5, 30, 10, $captcha, $str_color);

    // 绘制干扰线
    for ($i = 0; $i < $lines; $i++)
    {
        $line_color = imagecolorallocate($img, mt_rand(100, 160), mt_rand(100, 160), mt_rand(100, 160));
        imageline($img, mt_rand(0, $width), mt_rand(0, $height), mt_rand(0, $width), mt_rand(0, $height), $line_color);
    }

    // 设置图像输出类型为 PNG
    header('content-type:image/png');

    // 输出图像
    imagepng($img);

    // 销毁图像资源，释放内存
    imagedestroy($img);
}
getCaptcha(100, 30);
?>