<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

final class SignedChat{
	public string $keyId;
	public string $senderId;
	public string $messageId;
	public string $scanText;
	public string $redactedText;
	public string $authorName;
	public string $signature;

	public static function read(ByteBufferReader $in) : self{
		$result = new self();
		$result->keyId = CommonTypes::getString($in);
		if(strlen($result->keyId) > 128){
			throw new PacketDecodeException("Invalid keyId");
		}
		$result->senderId = CommonTypes::getString($in);
		if(strlen($result->senderId) > 64){
			throw new PacketDecodeException("Invalid senderId");
		}
		$result->messageId = CommonTypes::getString($in);
		if(strlen($result->messageId) > 64){
			throw new PacketDecodeException("Invalid messageId");
		}
		$result->scanText = CommonTypes::getString($in);
		if(strlen($result->scanText) > 512){
			throw new PacketDecodeException("Invalid scanText");
		}
		$result->redactedText = CommonTypes::getString($in);
		if(strlen($result->redactedText) > 512){
			throw new PacketDecodeException("Invalid redactedText");
		}
		$result->authorName = CommonTypes::getString($in);
		if(strlen($result->authorName) > 192){
			throw new PacketDecodeException("Invalid authorName");
		}
		$result->signature = CommonTypes::getString($in);
		if(strlen($result->signature) > 256){
			throw new PacketDecodeException("Invalid signature");
		}
		return $result;
	}

	public function write(ByteBufferWriter $out) : void{
		if(strlen($this->keyId) > 128){
			throw new \InvalidArgumentException("Invalid keyId");
		}
		CommonTypes::putString($out, $this->keyId);
		if(strlen($this->senderId) > 64){
			throw new \InvalidArgumentException("Invalid senderId");
		}
		CommonTypes::putString($out, $this->senderId);
		if(strlen($this->messageId) > 64){
			throw new \InvalidArgumentException("Invalid messageId");
		}
		CommonTypes::putString($out, $this->messageId);
		if(strlen($this->scanText) > 512){
			throw new \InvalidArgumentException("Invalid scanText");
		}
		CommonTypes::putString($out, $this->scanText);
		if(strlen($this->redactedText) > 512){
			throw new \InvalidArgumentException("Invalid redactedText");
		}
		CommonTypes::putString($out, $this->redactedText);
		if(strlen($this->authorName) > 192){
			throw new \InvalidArgumentException("Invalid authorName");
		}
		CommonTypes::putString($out, $this->authorName);
		if(strlen($this->signature) > 256){
			throw new \InvalidArgumentException("Invalid signature");
		}
		CommonTypes::putString($out, $this->signature);
	}
}
