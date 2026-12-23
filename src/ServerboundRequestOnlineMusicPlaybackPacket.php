<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

final class ServerboundRequestOnlineMusicPlaybackPacket extends DataPacket implements ServerboundPacket{
	public const NETWORK_ID = ProtocolInfo::SERVERBOUND_REQUEST_ONLINE_MUSIC_PLAYBACK_PACKET;

	public int $requestId;
	public string $soundEventName;

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		$this->requestId = LE::readUnsignedInt($in);
		$this->soundEventName = CommonTypes::getString($in);
		if(strlen($this->soundEventName) > 256){
			throw new PacketDecodeException("Invalid soundEventName");
		}
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		LE::writeUnsignedInt($out, $this->requestId);
		if(strlen($this->soundEventName) > 256){
			throw new \InvalidArgumentException("Invalid soundEventName");
		}
		CommonTypes::putString($out, $this->soundEventName);
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleServerboundRequestOnlineMusicPlayback($this);
	}
}
