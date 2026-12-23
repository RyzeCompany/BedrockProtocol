<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

final class VirtualContainerClosePacket extends DataPacket implements ClientboundPacket, ServerboundPacket{
	public const NETWORK_ID = ProtocolInfo::VIRTUAL_CONTAINER_CLOSE_PACKET;

	public int $sessionId;
	public int $kind;
	public int $cause;

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		$this->sessionId = VarInt::readUnsignedLong($in);
		if($this->sessionId === 0){
			throw new PacketDecodeException("Invalid sessionId");
		}
		$this->kind = Byte::readUnsigned($in);
		if($this->kind > 2){
			throw new PacketDecodeException("Invalid kind");
		}
		$this->cause = Byte::readUnsigned($in);
		if($this->cause > 7){
			throw new PacketDecodeException("Invalid cause");
		}
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		if($this->sessionId === 0){
			throw new \InvalidArgumentException("Invalid sessionId");
		}
		VarInt::writeUnsignedLong($out, $this->sessionId);
		if($this->kind > 2){
			throw new \InvalidArgumentException("Invalid kind");
		}
		Byte::writeUnsigned($out, $this->kind);
		if($this->cause > 7){
			throw new \InvalidArgumentException("Invalid cause");
		}
		Byte::writeUnsigned($out, $this->cause);
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleVirtualContainerClose($this);
	}
}
