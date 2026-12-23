<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;

final class VirtualContainerOpenPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::VIRTUAL_CONTAINER_OPEN_PACKET;

	public int $windowId;
	public int $sessionId;
	public string $title;
	/** @var list<ItemStackWrapper> */
	public array $slots = [];

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		$this->windowId = Byte::readUnsigned($in);
		$this->sessionId = VarInt::readUnsignedLong($in);
		if($this->sessionId === 0){
			throw new PacketDecodeException("Invalid sessionId");
		}
		$this->title = CommonTypes::getString($in);
		if(strlen($this->title) > 256){
			throw new PacketDecodeException("Invalid title");
		}
		$count = VarInt::readUnsignedInt($in);
		if($count > 54 || $count === 0){
			throw new PacketDecodeException("Invalid slots count");
		}
		$this->slots = [];
		for($i = 0; $i < $count; ++$i){
			$this->slots[] = CommonTypes::getItemStackWrapper($in, $protocolId);
		}
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		Byte::writeUnsigned($out, $this->windowId);
		if($this->sessionId === 0){
			throw new \InvalidArgumentException("Invalid sessionId");
		}
		VarInt::writeUnsignedLong($out, $this->sessionId);
		if(strlen($this->title) > 256){
			throw new \InvalidArgumentException("Invalid title");
		}
		CommonTypes::putString($out, $this->title);
		if(count($this->slots) > 54 || $this->slots === []){
			throw new \InvalidArgumentException("Invalid slots count");
		}
		VarInt::writeUnsignedInt($out, count($this->slots));
		foreach($this->slots as $entry){
			CommonTypes::putItemStackWrapper($out, $entry, $protocolId);
		}
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleVirtualContainerOpen($this);
	}
}
