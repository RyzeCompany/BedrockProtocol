<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

final class ChatFormatting{
	public ?string $namePrefix = null;
	public ?string $namePostfix = null;
	public ?string $messagePrefix = null;
	public ?string $messagePostfix = null;

	public static function read(ByteBufferReader $in) : self{
		$result = new self();
		$result->namePrefix = CommonTypes::readOptional($in, static fn(ByteBufferReader $in) => CommonTypes::getString($in));
		if($result->namePrefix !== null && strlen($result->namePrefix) > 64){
			throw new PacketDecodeException("Invalid namePrefix");
		}
		$result->namePostfix = CommonTypes::readOptional($in, static fn(ByteBufferReader $in) => CommonTypes::getString($in));
		if($result->namePostfix !== null && strlen($result->namePostfix) > 64){
			throw new PacketDecodeException("Invalid namePostfix");
		}
		$result->messagePrefix = CommonTypes::readOptional($in, static fn(ByteBufferReader $in) => CommonTypes::getString($in));
		if($result->messagePrefix !== null && strlen($result->messagePrefix) > 64){
			throw new PacketDecodeException("Invalid messagePrefix");
		}
		$result->messagePostfix = CommonTypes::readOptional($in, static fn(ByteBufferReader $in) => CommonTypes::getString($in));
		if($result->messagePostfix !== null && strlen($result->messagePostfix) > 64){
			throw new PacketDecodeException("Invalid messagePostfix");
		}
		return $result;
	}

	public function write(ByteBufferWriter $out) : void{
		if($this->namePrefix !== null && strlen($this->namePrefix) > 64){
			throw new \InvalidArgumentException("Invalid namePrefix");
		}
		CommonTypes::writeOptional($out, $this->namePrefix, static fn(ByteBufferWriter $out, string $v) => CommonTypes::putString($out, $v));
		if($this->namePostfix !== null && strlen($this->namePostfix) > 64){
			throw new \InvalidArgumentException("Invalid namePostfix");
		}
		CommonTypes::writeOptional($out, $this->namePostfix, static fn(ByteBufferWriter $out, string $v) => CommonTypes::putString($out, $v));
		if($this->messagePrefix !== null && strlen($this->messagePrefix) > 64){
			throw new \InvalidArgumentException("Invalid messagePrefix");
		}
		CommonTypes::writeOptional($out, $this->messagePrefix, static fn(ByteBufferWriter $out, string $v) => CommonTypes::putString($out, $v));
		if($this->messagePostfix !== null && strlen($this->messagePostfix) > 64){
			throw new \InvalidArgumentException("Invalid messagePostfix");
		}
		CommonTypes::writeOptional($out, $this->messagePostfix, static fn(ByteBufferWriter $out, string $v) => CommonTypes::putString($out, $v));
	}
}
