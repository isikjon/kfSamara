<?php

require_once __DAL			. 'base.php';

require_once __ENTITIES		. 'saybot.php';

class Saybot extends Base {

    private $url		= __SAYBOT_URL;
    private $token		= __SAYBOT_TOKEN;

    public function send($order, $products, $isdelay, $text, $textdelay, $textpickup, $textpickupdelay, $isstandart) {


//        $data = [
//            "order_id" => (int)$order->id,
//            "client" =>  (string)$order->id,
//            "phone" =>(string)$order->phone,
//            "address" =>(string)$order->address,
//            "price_full" =>(string)$order->priceFull,
//            "isPickup" =>(bool)$order->isPickup,
//            "isdelay" =>(bool)$isdelay,
//            "textpickupdelay" =>(string)$textpickupdelay,
//            "textdelay" =>(string)$textdelay,
//            "textpickup" =>(string)$textpickup,
//            "text" =>(string)$text,
//            "isstandart" =>(bool)$isstandart,
//            "order_date" => $order->dateCreate ?? null,
//        ];

        $data = array(
            "order_id" => (int)$order->id,
            "client" =>  (string)$order->id,
            "phone" =>(string)$order->phone,
            "address" =>(string)$order->address,
            "price_full" =>(string)$order->priceFull,
            "isPickup" =>(bool)$order->isPickup,
            "isdelay" =>(bool)$isdelay,
            "textpickupdelay" =>(string)$textpickupdelay,
            "textdelay" =>(string)$textdelay,
            "textpickup" =>(string)$textpickup,
            "text" =>(string)$text,
            "isstandart" =>(bool)$isstandart,
            "order_date" => $order->dateCreate ?? null,
        );

        $dataProducts = array();
        foreach ($products as $product) {
            $productPosition = explode(',',$product);
            $name = $productPosition[0];
            $countWithMeasure = $productPosition[1];
            $pattern = '/[^0-9]/';
            $amount = preg_replace($pattern, "", $countWithMeasure);
            array_push($dataProducts, array(
                "food" => $name,
                "amount" => (string)$amount,
            ));
//            $dataProducts[]= [
//                "food" => $name,
//                "amount" => (string)$amount,
//            ];
        }
        $data["order"] = $dataProducts;

        $data = sprintf('[%s]', json_encode($data));
        Logs::add($data, 'saybot.send');
        return $this->add($data);
    }

    // functions

    private function add($data) {

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://kfgolos.online/api/sip/makecall");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_HTTPHEADER , [
            'Accept: application/json',
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        Logs::add($response, 'saybot.send.result');

        return $response;
    }

//    private function add($data) {
//        $ch = curl_init();
//        curl_setopt($ch, CURLOPT_URL, $this->url . $this->token);
//        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
//        curl_setopt($ch, CURLOPT_POST, TRUE);
//        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
//        $response = curl_exec($ch);
//        curl_close($ch);
//        return $response;
//    }
    private function addressFix($address) {
        if (strpos('улица', $address) === false) {
            $address = str_replace('ул. ул.', 'улица', $address);
            $address = str_replace('ул. ул', 'улица', $address);
            $address = str_replace('ул. улица', 'улица', $address);
            $address = str_replace('улица улица', 'улица', $address);
        } else {
            $address = str_replace('ул. ул.', '', $address);
            $address = str_replace('ул.', '', $address);
            $address = trim($address);
        }
        $address = str_replace('кв.', 'квартира', $address);
        return $address;
    }
    private function dateGet($date) {
        $dt = new DateTime();
        $dt->setTimestamp($date);
        $intlFormatter = new IntlDateFormatter('ru_RU', IntlDateFormatter::SHORT, IntlDateFormatter::SHORT);
        $intlFormatter->setPattern('d MMMM в H:mm');
        return $intlFormatter->format($dt);
    }
}

?>