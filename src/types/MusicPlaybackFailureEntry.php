<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

final class MusicPlaybackFailureEntry{
	public string $state;
	public string $description;

	public static function read(ByteBufferReader $in) : self{
		$result = new self();
		$result->state = CommonTypes::getString($in);
		$result->description = CommonTypes::getString($in);
		if(strlen($result->description) > 65536){
			throw new PacketDecodeException("Invalid description");
		}
		return $result;
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->state);
		if(strlen($this->description) > 65536){
			throw new \InvalidArgumentException("Invalid description");
		}
		CommonTypes::putString($out, $this->description);
	}
}
